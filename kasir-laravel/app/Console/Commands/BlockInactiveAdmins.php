<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use Carbon\Carbon;

class BlockInactiveAdmins extends Command
{
    protected $signature = 'admins:block-inactive';
    protected $description = 'Block super_admin & kasir yang tidak login selama 7 hari';

    public function handle()
    {
        $limitDate = Carbon::now()->subDays(7);

        $updated = Admin::whereIn('level', ['super_admin', 'kasir'])
            ->where('status', 'active')
            ->whereNotNull('last_login')
            ->where('last_login', '<', $limitDate)
            ->update(['status' => 'blocked']);

        $this->info("Inactive admins blocked: {$updated}");
        return 0;
    }
}
