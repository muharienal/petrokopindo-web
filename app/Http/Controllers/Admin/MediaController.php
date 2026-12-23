<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $records = Media::latest('id')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('path', 'like', "%$q%")->orWhere('alt', 'like', "%$q%")))
            ->paginate(40)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'items' => $records->map(fn ($m) => ['id' => $m->id, 'path' => $m->path, 'url' => media($m->path), 'alt' => $m->alt]),
                'next' => $records->nextPageUrl(),
            ]);
        }

        return view('admin.media', compact('records', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:15360']], [], ['file' => 'gambar']);
        $media = ImageStore::store($request->file('file'));

        return $request->expectsJson()
            ? response()->json(['path' => $media->path, 'url' => media($media->path), 'alt' => $media->alt])
            : back()->with('ok', 'Gambar diunggah.');
    }

    public function update(Request $request, Media $media)
    {
        $media->update($request->validate(['alt' => ['nullable', 'string', 'max:255']]));

        return back()->with('ok', 'Keterangan gambar disimpan.');
    }

    public function destroy(Media $media)
    {
        if ($where = $this->usedIn($media->path)) {
            return back()->withErrors(['media' => "Gambar masih dipakai di: $where. Ganti dulu gambarnya di sana."]);
        }

        Storage::disk('media')->delete($media->path);
        \App\Support\Thumbs::delete($media->path);
        $media->delete();

        return back()->with('ok', 'Gambar dihapus.');
    }

    private function usedIn(string $path): ?string
    {
        // JSON menyimpan garis miring sebagai \/
        $needles = array_unique([$path, str_replace('/', '\/', $path)]);
        $places = [
            'halaman' => ['pages', ['hero_image', 'card_image', 'sections', 'data'], 'title'],
            'artikel' => ['posts', ['image', 'body'], 'title'],
            'dokumen' => ['documents', ['image'], 'title'],
            'klien' => ['clients', ['logo'], 'name'],
            'pengaturan' => ['settings', ['value'], 'key'],
        ];

        foreach ($places as $label => [$table, $columns, $title]) {
            foreach (DB::table($table)->select([$title, ...$columns])->cursor() as $row) {
                foreach ($columns as $column) {
                    foreach ($needles as $needle) {
                        if (str_contains((string) $row->{$column}, $needle)) {
                            return $label.' “'.$row->{$title}.'”';
                        }
                    }
                }
            }
        }

        return null;
    }
}
