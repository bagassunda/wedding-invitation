<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:create')]
#[Description('Buat akun administrator Janjiarsa')]
class CreateAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Jalankan secara interaktif untuk memasukkan kata sandi.');

            return self::FAILURE;
        }

        $data = validator([
            'email' => $this->ask('Email admin'),
            'password' => $this->secret('Kata sandi (minimal 12 karakter)'),
            'password_confirmation' => $this->secret('Ulangi kata sandi'),
        ], [
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:12|confirmed',
        ]);
        if ($data->fails()) {
            $this->error($data->errors()->first());

            return self::FAILURE;
        }

        User::create(['name' => 'Administrator', ...$data->validated()]);
        $this->info('Administrator berhasil dibuat.');

        return self::SUCCESS;
    }
}
