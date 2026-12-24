<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\SuperAdmin;
use App\Models\SupportMessage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Admin dashboard. Reply stats are only built for super admins.
     */
    public function index(Request $request): View
    {
        $replyStats = [];

        if ($request->user()->isSuperAdmin()) {
            $rows = SupportMessage::query()
                ->where('sender', SupportMessage::SENDER_ADMIN)
                ->selectRaw('admin_id, super_admin_id, count(*) as total')
                ->groupBy('admin_id', 'super_admin_id')
                ->get();

            $admins = Admin::withTrashed()
                ->with('user')
                ->whereIn('id', $rows->pluck('admin_id')->filter()->unique())
                ->get()
                ->keyBy('id');

            $superAdmins = SuperAdmin::withTrashed()
                ->with('user')
                ->whereIn('id', $rows->pluck('super_admin_id')->filter()->unique())
                ->get()
                ->keyBy('id');

            $stats = [];

            foreach ($rows as $row) {
                if ($row->super_admin_id) {
                    $key = 's:'.$row->super_admin_id;
                    $name = $superAdmins->get($row->super_admin_id)?->user?->profileName();
                } elseif ($row->admin_id) {
                    $key = 'a:'.$row->admin_id;
                    $name = $admins->get($row->admin_id)?->user?->profileName();
                } else {
                    $key = 'none';
                    $name = null;
                }

                if (! filled($name) || $name === '—') {
                    $name = 'نامشخص';
                }

                if (! isset($stats[$key])) {
                    $stats[$key] = ['name' => $name, 'count' => 0];
                }

                $stats[$key]['count'] += (int) $row->total;
            }

            $replyStats = array_values($stats);

            usort($replyStats, fn (array $a, array $b) => $b['count'] <=> $a['count']);
        }

        return view('admin.index', compact('replyStats'));
    }
}
