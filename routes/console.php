<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('laundry:setup', function () {
    if (! config('app.key') && $this->call('key:generate') !== 0) {
        return 1;
    }

    return $this->call('migrate');
})->purpose('Menyiapkan skema dan mempertahankan kunci aplikasi yang sudah ada');

Artisan::command('laundry:operator {--if-empty : Lewati bila sudah ada akun}', function () {
    if ($this->option('if-empty') && User::exists()) {
        return;
    }
    $name = text('Nama petugas', required: true, validate: ['name' => 'string|max:120']);
    $email = text('Email petugas', required: true, validate: ['email' => 'email|max:255|unique:users,email']);
    $secret = password('Kata sandi (minimal 12 karakter)', required: true, validate: ['password' => 'min:12']);
    User::create(['name' => $name, 'email' => strtolower($email), 'password' => $secret]);
    $this->info('Akun petugas dibuat.');
})->purpose('Membuat akun petugas melalui terminal lokal');
