<?php

return [
    'required' => 'Isi :attribute.',
    'required_without' => 'Isi :attribute.',
    'email' => 'Gunakan alamat email yang valid.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => 'Format :attribute harus :values.',
    'exists' => 'Pilihan :attribute sudah tidak tersedia.',
    'unique' => ':attribute sudah terdaftar.',
    'in' => 'Pilihan :attribute tidak tersedia.',
    'string' => ':attribute harus berupa teks.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'numeric' => ':attribute harus berupa angka.',
    'regex' => 'Periksa format :attribute.',
    'decimal' => 'Gunakan hingga dua angka di belakang koma untuk :attribute.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi saat ini tidak cocok.',
    'prohibits' => 'Simpan satu perubahan pesanan setiap kali.',
    'between' => ['numeric' => ':attribute harus antara :min dan :max.'],
    'min' => ['numeric' => 'Nilai minimum :attribute adalah :min.', 'string' => ':attribute minimal :min karakter.'],
    'max' => [
        'numeric' => 'Nilai maksimum :attribute adalah :max.',
        'string' => ':attribute maksimal :max karakter.',
        'file' => 'Ukuran :attribute maksimal :max KB.',
    ],
    'attributes' => [
        'name' => 'nama', 'phone' => 'nomor telepon', 'address' => 'alamat',
        'service_id' => 'layanan', 'location_id' => 'area jemput', 'weight' => 'berat atau jumlah',
        'customer_id' => 'pelanggan', 'proof' => 'bukti transfer', 'password' => 'kata sandi',
        'service_name' => 'nama layanan', 'price' => 'tarif', 'unit' => 'satuan', 'icon' => 'ikon',
        'description' => 'deskripsi', 'month' => 'bulan', 'year' => 'tahun', 'q' => 'pencarian',
    ],
];
