<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Console\Command;

class MakeOwnerCommand extends Command
{
    protected $signature = 'admin:owner {phone : Phone number of the site owner}';

    protected $description = 'Make a user the site owner (special super admin)';

    public function handle(): int
    {
        $phone = OtpService::normalizePhone($this->argument('phone'));

        if (! OtpService::isValidPhone($phone)) {
            $this->error('Phone number is not valid. Example: 09123456789');

            return self::FAILURE;
        }

        $user = User::firstOrCreate(['phone' => $phone]);

        Admin::where('user_id', $user->id)->delete();

        $superAdmin = SuperAdmin::withTrashed()->firstOrNew(['user_id' => $user->id]);
        $superAdmin->is_owner = true;
        $superAdmin->deleted_at = null;
        $superAdmin->save();

        $this->info("Owner is set for user #{$user->id} ({$phone}).");

        if (! $user->hasAdminProfile()) {
            $this->info('On first login the owner must verify the phone with OTP, then set name, national code and password.');
        }

        return self::SUCCESS;
    }
}
