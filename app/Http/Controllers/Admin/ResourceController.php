<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    private function resource(string $key): Resource
    {
        $resource = Registry::get($key);
        Gate::authorize($resource->ability);

        return $resource;
    }

    public function index(Request $request, string $key)
    {
        $resource = $this->resource($key);
        $q = trim((string) $request->query('q'));

        $records = $resource->ordered($resource->query())
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($resource, $q) {
                foreach ($resource->search as $column) {
                    $w->orWhere($column, 'like', '%'.addcslashes($q, '%_\\').'%');
                }
            }))
            ->paginate(25)->withQueryString();

        return view('admin.resource.index', compact('resource', 'records', 'q'));
    }

    public function create(string $key)
    {
        $resource = $this->resource($key);
        abort_unless($resource->canCreate, 404);

        return $this->form($resource, $resource->newRecord());
    }

    public function edit(string $key, string $id)
    {
        $resource = $this->resource($key);

        return $this->form($resource, $resource->find($id));
    }

    private function form(Resource $resource, Model $record)
    {
        $fields = collect($resource->fields($record))->groupBy('group');

        return view('admin.resource.form', compact('resource', 'record', 'fields'));
    }

    public function store(Request $request, string $key)
    {
        $resource = $this->resource($key);
        abort_unless($resource->canCreate, 404);

        return $this->save($request, $resource, $resource->newRecord());
    }

    public function update(Request $request, string $key, string $id)
    {
        $resource = $this->resource($key);

        return $this->save($request, $resource, $resource->find($id));
    }

    private function save(Request $request, Resource $resource, Model $record)
    {
        $existing = $record->exists ? $record : null;
        $fields = $resource->fields($record);
        $extra = $resource->rules($existing);

        // Titik pada nama atribut (mis. data.hero_title) dikirim sebagai data__hero_title.
        $rules = $names = [];
        foreach ($fields as $field) {
            $input = self::input($field);
            $rules[$input] = array_merge($field->validation(), $extra[$field->name] ?? []);
            $names[$input] = Str::lower($field->label);
            unset($extra[$field->name]);
        }
        $data = $request->validate($rules + $extra, [], $names);

        $values = [];
        foreach ($fields as $field) {
            $value = $data[self::input($field)] ?? null;
            if ($field->type === 'file') {
                if ($value) {
                    $values[$field->name] = $this->storeDocument($value);
                }

                continue;
            }
            $values[$field->name] = $field->normalize($value);
        }

        DB::transaction(function () use ($resource, $record, $values) {
            $resource->fill($record, $values);
            $record->save();
            $resource->saved($record, $values);
        });

        return redirect()->route('admin.resource.edit', [$resource->key, $record->getKey()])
            ->with('ok', Str::ucfirst($resource->singular).' disimpan.');
    }

    private function storeDocument($file): string
    {
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'dokumen';
        // Ekstensi diambil dari isi berkas, bukan dari nama yang dikirim browser.
        $path = Str::limit($name, 80, '').'-'.Str::lower(Str::random(6)).'.'.$file->extension();
        Storage::disk('documents')->putFileAs('', $file, $path);

        return $path;
    }

    public function destroy(string $key, string $id)
    {
        $resource = $this->resource($key);
        $record = $resource->find($id);
        abort_unless($resource->canDelete($record), 403, 'Data ini dipakai sistem dan tidak bisa dihapus.');
        $title = $resource->title($record);
        $record->delete();

        return redirect()->route('admin.resource.index', $key)->with('ok', "“{$title}” dihapus.");
    }

    public static function input(Field $field): string
    {
        return str_replace('.', '__', $field->name);
    }
}
