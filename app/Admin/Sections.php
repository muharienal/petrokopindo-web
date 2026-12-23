<?php

namespace App\Admin;

/** Jenis bagian yang bisa disusun di halaman. Tampilannya ada di resources/views/sections. */
class Sections
{
    public static function field(): Field
    {
        $heading = fn () => Field::make('text', 'heading', 'Judul bagian');
        $intro = fn () => Field::make('richtext', 'intro', 'Pengantar');
        $image = fn () => Field::make('image', 'image', 'Gambar');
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
                    Field::make('image', 'image', 'Foto'),
                    Field::make('icon', 'icon', 'Ikon garis'),
                    Field::make('image', 'icon_image', 'Ikon gambar atau logo (menggantikan ikon garis)'),
                ], 'Kartu'),
                $outro(),
            ]],
            'steps' => ['label' => 'Langkah berurutan', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'title', 'Langkah'), Field::make('richtext', 'text', 'Penjelasan'), Field::make('icon', 'icon', 'Ikon'), Field::make('image', 'icon_image', 'Ikon gambar (menggantikan ikon)')], 'Langkah'),
                $outro(),
            ]],
            'timeline' => ['label' => 'Linimasa', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'year', 'Tahun'), Field::make('text', 'title', 'Judul'), Field::make('richtext', 'text', 'Teks')], 'Peristiwa'),
            ]],
            'stats' => ['label' => 'Angka', 'fields' => [
                $heading(), $intro(), $image(), Field::make('text', 'image_alt', 'Keterangan gambar'),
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
                $heading(), $intro(), $image(),
                $items([Field::make('text', 'title', 'Butir'), Field::make('text', 'note', 'Catatan')], 'Butir'),
            ]],
            'accordion' => ['label' => 'Isi buka-tutup', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'title', 'Judul'), Field::make('richtext', 'text', 'Isi')], 'Panel'),
                $outro(),
            ]],
            'faq' => ['label' => 'Tanya jawab', 'fields' => [
                $heading(), $image(),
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
            'quote' => ['label' => 'Pernyataan', 'fields' => [$heading(), Field::make('richtext', 'body', 'Isi'), $image()]],
            'links' => ['label' => 'Kartu tautan', 'fields' => [
                $heading(), $intro(),
                $items([Field::make('text', 'title', 'Judul'), Field::make('text', 'text', 'Keterangan'), Field::make('url', 'url', 'Tujuan'), Field::make('icon', 'icon', 'Ikon')], 'Kartu'),
            ]],
            'callout' => ['label' => 'Sorotan dengan tombol', 'fields' => [
                $heading(), Field::make('image', 'image', 'Logo'),
                Field::make('richtext', 'body', 'Isi'),
                Field::make('text', 'button_label', 'Teks tombol'),
                Field::make('url', 'button_url', 'Tujuan tombol'),
            ]],
        ]);
    }
}
