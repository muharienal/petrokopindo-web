<?php

namespace App\Admin;

/** Jenis bagian yang bisa disusun di halaman. Tampilannya ada di resources/views/sections. */
class Sections
{
    public static function field(): Field
    {
        $heading = fn () => Field::make('text', 'heading', 'Judul bagian');
        $intro = fn () => Field::make('richtext', 'intro', 'Pengantar');
        $outro = fn () => Field::make('richtext', 'outro', 'Penutup');
        $items = fn (array $fields, string $label = 'Daftar isi') => Field::make('repeater', 'items', $label)->children($fields);

        return Field::make('sections', 'sections', 'Bagian halaman')->children([
            'text' => ['label' => 'Teks dan gambar', 'fields' => [
                $heading(),
                Field::make('richtext', 'body', 'Isi'),
                Field::make('image', 'image', 'Gambar'),
                Field::make('text', 'image_alt', 'Keterangan gambar'),
                Field::make('toggle', 'wide', 'Tampilkan gambar selebar halaman'),
            ]],
            'cards' => ['label' => 'Kartu poin', 'fields' => [
                $heading(), $intro(),
                $items([
                    Field::make('text', 'title', 'Judul'),
                    Field::make('richtext', 'text', 'Teks'),
                    Field::make('icon', 'icon', 'Ikon'),
                    Field::make('image', 'image', 'Gambar (menggantikan ikon)'),
                ], 'Kartu'),
                $outro(),
            ]],
            'steps' => ['label' => 'Langkah berurutan', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'title', 'Langkah'), Field::make('richtext', 'text', 'Penjelasan')], 'Langkah'),
                $outro(),
            ]],
            'timeline' => ['label' => 'Linimasa', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'year', 'Tahun'), Field::make('text', 'title', 'Judul'), Field::make('richtext', 'text', 'Teks')], 'Peristiwa'),
            ]],
            'stats' => ['label' => 'Angka', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'value', 'Angka'), Field::make('text', 'label', 'Keterangan')], 'Angka'),
                $outro(),
            ]],
            'table' => ['label' => 'Tabel', 'fields' => [
                $heading(), $intro(),
                Field::make('text', 'col1', 'Judul kolom 1'),
                Field::make('text', 'col2', 'Judul kolom 2'),
                Field::make('text', 'col3', 'Judul kolom 3 (boleh kosong)'),
                $items([Field::make('text', 'c1', 'Kolom 1'), Field::make('text', 'c2', 'Kolom 2'), Field::make('text', 'c3', 'Kolom 3')], 'Baris'),
                $outro(),
            ]],
            'list' => ['label' => 'Daftar ringkas', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'title', 'Butir'), Field::make('text', 'note', 'Catatan')], 'Butir'),
            ]],
            'accordion' => ['label' => 'Isi buka-tutup', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'title', 'Judul'), Field::make('richtext', 'text', 'Isi')], 'Panel'),
                $outro(),
            ]],
            'faq' => ['label' => 'Tanya jawab', 'fields' => [
                $heading(),
                $items([Field::make('text', 'q', 'Pertanyaan'), Field::make('richtext', 'a', 'Jawaban')], 'Pertanyaan'),
            ]],
            'gallery' => ['label' => 'Galeri foto', 'fields' => [
                $heading(),
                $items([Field::make('image', 'image', 'Foto'), Field::make('text', 'alt', 'Keterangan')], 'Foto'),
            ]],
            'people' => ['label' => 'Orang / tim', 'fields' => [
                $heading(),
                $items([Field::make('text', 'name', 'Nama'), Field::make('text', 'role', 'Jabatan'), Field::make('image', 'image', 'Foto')], 'Orang'),
            ]],
            'quote' => ['label' => 'Pernyataan', 'fields' => [$heading(), Field::make('richtext', 'body', 'Isi')]],
            'callout' => ['label' => 'Sorotan dengan tombol', 'fields' => [
                $heading(),
                Field::make('richtext', 'body', 'Isi'),
                Field::make('text', 'button_label', 'Teks tombol'),
                Field::make('url', 'button_url', 'Tujuan tombol'),
            ]],
        ]);
    }
}
