<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DisableDemoAccounts extends Command
{
    protected $signature = 'yasratex:disable-demo';

    protected $description = 'Désactive les comptes de démonstration et révoque leurs sessions actives.';

    public function handle(): int
    {
        $demoEmails = [
            'admin@yasratex.dz',
            'sara@yasratex.dz',
            'ahmed@yasratex.dz',
        ];

        $users = User::whereIn('email', $demoEmails)->get();

        foreach ($users as $user) {
            $user->status = User::STATUS_INACTIVE;
            $user->save();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            $this->info("Compte désactivé : {$user->email}");
        }

        return self::SUCCESS;
    }
}
