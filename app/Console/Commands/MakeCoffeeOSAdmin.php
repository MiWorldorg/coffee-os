<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeCoffeeOSAdmin extends Command
{
    protected $signature = 'coffeeos:make-admin
                            {--name= : Administrator display name}
                            {--username= : Optional username}
                            {--phone= : Administrator phone number}';

    protected $description = 'Create an administrator account or explicitly promote an existing account.';

    public function handle(): int
    {
        $name = trim((string) ($this->option('name') ?: $this->ask('Administrator name')));
        $phone = trim((string) ($this->option('phone') ?: $this->ask('Phone number used to sign in')));
        $username = trim((string) ($this->option('username') ?: $this->ask('Username (optional)')));

        if ($name === '' || $phone === '') {
            $this->error('Name and phone number are required.');

            return self::FAILURE;
        }

        $user = User::query()->where('phone_number', $phone)->first();

        if ($user) {
            if ($user->type === 'admin') {
                $this->info('This account is already an administrator.');

                return self::SUCCESS;
            }

            if (! $this->confirm('An account already uses this phone number. Promote it to administrator?', false)) {
                $this->warn('No changes were made.');

                return self::FAILURE;
            }

            $user->type = 'admin';
            $user->save();

            $this->info('Existing account promoted to administrator. Its password was not changed.');

            return self::SUCCESS;
        }

        $password = (string) $this->secret('Choose a password (at least 12 characters)');
        if (strlen($password) < 12) {
            $this->error('The password must contain at least 12 characters.');

            return self::FAILURE;
        }

        $confirmation = (string) $this->secret('Confirm password');
        if (! hash_equals($password, $confirmation)) {
            $this->error('The passwords do not match.');

            return self::FAILURE;
        }

        $user = new User();
        $user->name = $name;
        $user->username = $username !== '' ? $username : null;
        $user->phone_number = $phone;
        $user->password = Hash::make($password);
        $user->type = 'admin';
        $user->save();

        $this->info('Administrator account created. Sign in with the phone number and password you entered.');

        return self::SUCCESS;
    }
}
