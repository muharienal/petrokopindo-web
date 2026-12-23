<?php

return [
    'required' => 'Isi :attribute.',
    'required_with' => 'Isi :attribute.',
    'email' => 'Format email tidak valid.',
    'string' => ':Attribute harus berupa teks.',
    'integer' => ':Attribute harus berupa angka.',
    'boolean' => ':Attribute tidak valid.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'array' => ':Attribute tidak valid.',
    'json' => ':Attribute tidak valid.',
    'in' => 'Pilihan :attribute tidak valid.',
    'not_in' => ':Attribute ini dipakai sistem. Pilih yang lain.',
    'exists' => 'Pilihan :attribute tidak ditemukan.',
    'unique' => ':Attribute ini sudah dipakai.',
    'confirmed' => 'Konfirmasi :attribute tidak sama.',
    'current_password' => 'Password sekarang salah.',
    'regex' => 'Format :attribute tidak sesuai.',
    'mimes' => ':Attribute harus berformat :values.',
    'file' => ':Attribute harus berupa berkas.',
    'uploaded' => ':Attribute gagal diunggah. Ukurannya mungkin melebihi batas server.',
    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
        'numeric' => ':Attribute maksimal :max.',
        'file' => ':Attribute maksimal :max KB.',
        'array' => ':Attribute maksimal :max berkas.',
    ],
    'min' => [
        'string' => ':Attribute minimal :min karakter.',
        'numeric' => ':Attribute minimal :min.',
    ],
    'password' => [
        'letters' => ':Attribute harus berisi huruf.',
        'numbers' => ':Attribute harus berisi angka.',
    ],
    'attributes' => [
        'name' => 'nama', 'company' => 'nama perusahaan', 'phone' => 'nomor telepon', 'message' => 'pesan',
        'service' => 'layanan', 'location' => 'lokasi pekerjaan', 'schedule' => 'jadwal', 'cv' => 'CV',
        'category' => 'jenis pelanggaran', 'what' => 'apa yang terjadi', 'who' => 'pihak yang terlibat', 'when' => 'waktu kejadian',
        'where' => 'lokasi kejadian', 'why' => 'alasan', 'how' => 'kronologi', 'reporter' => 'nama', 'contact' => 'kontak', 'files.*' => 'lampiran', 'password' => 'password',
    ],
];
