<?php

return [
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi.',
    'required_unless' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'digits' => ':Attribute harus :digits angka.',
    'digits_between' => ':Attribute harus :min sampai :max angka.',
    'unique' => ':Attribute sudah terdaftar.',
    'exists' => ':Attribute tidak ditemukan.',
    'date' => ':Attribute bukan tanggal yang benar.',
    'before_or_equal' => ':Attribute tidak boleh melewati hari ini.',
    'in' => 'Pilihan :attribute tidak sesuai.',
    'file' => ':Attribute harus berupa file.',
    'uploaded' => ':Attribute gagal diunggah. Periksa ukuran filenya.',
    'mimes' => ':Attribute harus berformat :values.',
    'confirmed' => 'Ulangan :attribute tidak sama.',
    'different' => ':Attribute harus berbeda dari :other.',
    'current_password' => 'Password lama salah.',
    'max' => ['string' => ':Attribute maksimal :max karakter.', 'file' => ':Attribute maksimal :max KB.'],
    'min' => ['string' => ':Attribute minimal :min karakter.'],
    'password' => [
        'letters' => ':Attribute harus mengandung huruf.',
        'numbers' => ':Attribute harus mengandung angka.',
    ],
    'attributes' => [
        'nik' => 'NIK', 'no_kk' => 'No KK', 'nama' => 'nama', 'name' => 'nama',
        'tempat_lahir' => 'tempat lahir', 'tanggal_lahir' => 'tanggal lahir', 'jenis_kelamin' => 'jenis kelamin',
        'rt' => 'RT', 'rw' => 'RW', 'status_perkawinan' => 'status perkawinan',
        'password' => 'password baru', 'password_lama' => 'password lama', 'username' => 'username',
        'keperluan' => 'keperluan', 'catatan' => 'alasan penolakan', 'syarat' => 'syarat', 'berkas.*' => 'berkas',
    ],
];
