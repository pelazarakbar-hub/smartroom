<?php

// Terjemahan sebagian. Aturan yang tidak ada di sini otomatis memakai bahasa Inggris bawaan Laravel.
return [
    'accepted' => ':Attribute harus diterima.',
    'array' => ':Attribute harus berupa daftar.',
    'between' => [
        'numeric' => ':Attribute harus di antara :min dan :max.',
        'string' => ':Attribute harus terdiri dari :min sampai :max karakter.',
    ],
    'boolean' => ':Attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi saat ini salah.',
    'email' => 'Format email belum benar. Contoh: nama@email.com',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'lowercase' => ':Attribute harus huruf kecil.',
    'max' => [
        'numeric' => ':Attribute tidak boleh lebih dari :max.',
        'string' => ':Attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'required' => 'Kolom :attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah dipakai.',

    'custom' => [
        'email' => [
            'email' => 'Format email belum benar. Contoh: nama@email.com',
            'unique' => 'Email ini sudah terdaftar. Masuk, atau gunakan email lain.',
        ],
        'password' => [
            'min' => 'Kata sandi minimal :min karakter.',
            'confirmed' => 'Kata sandi baru dan konfirmasinya belum sama.',
        ],
    ],

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'current_password' => 'kata sandi saat ini',
        'password_confirmation' => 'konfirmasi kata sandi',
        'phone' => 'nomor HP',
        'description' => 'keterangan',
        'room_id' => 'ruangan',
        'type' => 'jenis',
        'role' => 'peran',
        'level' => 'level',
        'temperature' => 'suhu',
        'humidity' => 'kelembapan',
        'light' => 'cahaya',
        'auto_fan_above' => 'suhu kipas otomatis',
    ],
];
