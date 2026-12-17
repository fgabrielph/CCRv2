<?php

namespace App\Console\Commands;

use App\Models\Ccr2Admin;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('ccr2:admin {USERID} {--remove : Remove CCR2 administrator access}')]
#[Description('Add or remove a CCR2 administrator by active ERM user ID')]
class Ccr2AdminCommand extends Command
{
    public function handle(): int
    {
        $userId = trim((string) $this->argument('USERID'));

        if ($userId === '') {
            $this->error('User ID is required.');

            return self::FAILURE;
        }

        if ($this->option('remove')) {
            $deleted = Ccr2Admin::query()->where('USERID', $userId)->delete();

            if ($deleted === 0) {
                $this->warn("User is not a CCR2 administrator: {$userId}");
            } else {
                $this->info("Removed CCR2 administrator: {$userId}");
            }

            return self::SUCCESS;
        }

        $activeUserExists = User::query()
            ->where('USERID', $userId)
            ->where('STATUS', 1)
            ->exists();

        if (! $activeUserExists) {
            $this->error("Active ERM user not found: {$userId}");

            return self::FAILURE;
        }

        $admin = Ccr2Admin::query()->firstOrCreate(['USERID' => $userId]);

        if ($admin->wasRecentlyCreated) {
            $this->info("Added CCR2 administrator: {$userId}");
        } else {
            $this->info("Already a CCR2 administrator: {$userId}");
        }

        return self::SUCCESS;
    }
}
