<?php

namespace App\Admin;

use App\Support\Html;

/**
 * Definisi satu isian formulir CMS. Dipakai untuk menampilkan, memvalidasi,
 * dan membersihkan data, jadi satu definisi cukup untuk ketiganya.
 */
class Field
{
    public ?string $help = null;

    public array $rules = [];

    public array $options = [];

    /** @var array<int, Field>|array<string, array{label: string, fields: array<int, Field>}> */
    public array $children = [];

    public bool $required = false;

    public string $group = 'main';

    public mixed $default = null;

    private function __construct(public string $type, public string $name, public string $label) {}

    public static function make(string $type, string $name, string $label): self
    {
        return new self($type, $name, $label);
    }

    public function help(string $help): self
    {
        $this->help = $help;

        return $this;
    }

    public function rules(mixed ...$rules): self
    {
        $this->rules = $rules;

        return $this;
    }

    public function required(): self
    {
        $this->required = true;

        return $this;
    }

    public function options(array $options): self
    {
        $this->options = $options;

        return $this;
    }

    public function children(array $children): self
    {
        $this->children = $children;

        return $this;
    }

    public function side(): self
    {
        $this->group = 'side';

        return $this;
    }

    public function default(mixed $value): self
    {
        $this->default = $value;

        return $this;
    }

    public function validation(): array
    {
        $base = [$this->required ? 'required' : 'nullable'];

        $type = match ($this->type) {
            'number' => ['integer', 'min:0', 'max:1000000'],
            'date', 'datetime' => ['date'],
            'email' => ['email', 'max:255'],
            'toggle' => ['boolean'],
            'select' => ['in:'.implode(',', array_keys($this->options))],
            'multiselect' => ['array'],
            'repeater', 'sections' => ['json', 'max:1000000'],
            'richtext' => ['string', 'max:500000'],
            'textarea' => ['string', 'max:5000'],
            'file' => ['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip', 'max:51200'],
            default => ['string', 'max:255'],
        };

        return array_merge($base, $type, $this->rules);
    }

    /** Mengubah nilai mentah dari formulir menjadi nilai yang aman disimpan. */
    public function normalize(mixed $value): mixed
    {
        return match ($this->type) {
            'richtext' => Html::clean($value),
            'toggle' => (bool) $value,
            'number' => (int) $value,
            'url' => Html::url($value),
            'image' => $this->image($value),
            'icon' => preg_match('/^[a-z0-9-]+$/', (string) $value) ? $value : null,
            'repeater' => $this->rows($value, $this->children),
            'sections' => $this->sections($value),
            'multiselect' => array_values((array) $value),
            'password' => $value,
            default => is_string($value) ? trim($value) : $value,
        };
    }

    private function image(mixed $value): ?string
    {
        $value = ltrim(preg_replace('~^/media/~', '', trim((string) $value)), '/');

        return $value !== '' && ! str_contains($value, '..') && preg_match('~^[\w./-]+$~', $value) ? $value : null;
    }

    private function decode(mixed $value): array
    {
        $value = is_string($value) ? json_decode($value, true) : $value;

        return is_array($value) ? array_values(array_filter($value, 'is_array')) : [];
    }

    private function rows(mixed $value, array $fields): array
    {
        $rows = array_map(fn ($row) => self::normalizeRow($row, $fields), $this->decode($value));

        return array_values(array_filter($rows, fn ($row) => array_filter($row)));
    }

    private function sections(mixed $value): array
    {
        $out = [];
        foreach ($this->decode($value) as $row) {
            $type = $row['type'] ?? null;
            if (is_string($type) && isset($this->children[$type])) {
                $out[] = ['type' => $type] + self::normalizeRow($row, $this->children[$type]['fields']);
            }
        }

        return $out;
    }

    private static function normalizeRow(array $row, array $fields): array
    {
        $out = [];
        foreach ($fields as $field) {
            $value = $row[$field->name] ?? null;
            if ($field->type !== 'repeater' && is_array($value)) {
                $value = null;
            }
            $out[$field->name] = $field->normalize($value) ?? '';
        }

        return $out;
    }

    /** Skema untuk pembangun formulir di browser. */
    public function schema(): array
    {
        return [
            'type' => $this->type,
            'name' => $this->name,
            'label' => $this->label,
            'help' => $this->help,
            'options' => $this->options ?: null,
            'children' => $this->type === 'sections'
                ? array_map(fn ($c) => ['label' => $c['label'], 'fields' => array_map(fn ($f) => $f->schema(), $c['fields'])], $this->children)
                : array_map(fn ($f) => $f->schema(), $this->children),
        ];
    }
}
