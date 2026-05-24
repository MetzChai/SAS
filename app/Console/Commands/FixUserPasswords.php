<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class FixUserPasswords extends Command
{
    protected $signature = 'sas:fix-passwords {--email= : Re-hash a single user by email}';

    protected $description = 'Convert plain-text or invalid user passwords to Bcrypt hashes';

    public function handle(): int
    {
        $query = User::query();

        if ($email = $this->option('email')) {
            $query->where('email', $email);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            $this->error('No users found.');

            return self::FAILURE;
        }

        $fixed = 0;

        foreach ($users as $user) {
            $raw = (string) $user->getRawOriginal('password');

            if ($this->isBcryptHash($raw)) {
                $this->line("OK: {$user->email}");

                continue;
            }

            $user->password = $raw;
            $user->save();

            $fixed++;
            $this->info("Fixed: {$user->email}");
        }

        $this->newLine();
        $this->info("Done. {$fixed} password(s) updated.");

        return self::SUCCESS;
    }

    private function isBcryptHash(string $value): bool
    {
        return preg_match('/^\$2[ayb]\$.{56}$/', $value) === 1
            || Hash::info($value)['algoName'] === 'bcrypt';
    }
}
