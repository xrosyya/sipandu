<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSipanduAdmin extends Command
{
    protected $signature = 'sipandu:admin';

    protected $description = 'Create the first SIPANDU administrator securely';

    public function handle()
    {
        if (User::where('role', 'admin')->exists()) {
            $this->error('Admin sudah tersedia. Perintah ini hanya untuk membuat akun Admin pertama.');

            return 1;
        }

        $name = $this->ask('Nama Admin');
        $email = $this->ask('Email Admin');
        $password = $this->secret('Kata sandi (minimal 8 karakter, huruf besar-kecil, angka, dan simbol)');
        $confirmation = $this->secret('Ulangi kata sandi');
        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'confirmation' => $confirmation],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[^A-Za-z0-9]/',
                ],
                'confirmation' => ['same:password'],
            ],
            [
                'password.regex' => 'Kata sandi harus memuat huruf besar, huruf kecil, angka, dan simbol.',
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return 1;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->info('Akun Admin berhasil dibuat.');

        return 0;
    }
}
