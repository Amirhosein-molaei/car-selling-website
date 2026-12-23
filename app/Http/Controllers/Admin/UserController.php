<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * List users with their role. Only super admins can open this page.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::when($search !== '', function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('phone', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('national_code', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.user.index', compact('users', 'search'));
    }

    /**
     * Give admin permission to a normal user.
     */
    public function giveAdmin(User $user)
    {
        if ($user->isSuperAdmin()) {
            return back()->with('success', 'این کاربر مدیر ارشد است.');
        }

        if (Admin::where('user_id', $user->id)->exists()) {
            return back()->with('success', 'این کاربر از قبل مدیر است.');
        }

        $admin = Admin::withTrashed()->firstOrNew(['user_id' => $user->id]);
        $admin->deleted_at = null;
        $admin->save();

        return back()->with('success', 'دسترسی مدیر به '.$user->fullName().' داده شد.');
    }

    /**
     * Take admin permission from an admin.
     */
    public function removeAdmin(User $user)
    {
        if ($user->isSuperAdmin()) {
            return back()->with('success', 'دسترسی مدیر ارشد با این دکمه تغییر نمی‌کند.');
        }

        $admin = Admin::where('user_id', $user->id)->first();

        if (! $admin) {
            return back()->with('success', 'این کاربر مدیر نیست.');
        }

        $admin->delete();

        return back()->with('success', 'دسترسی مدیر از '.$user->fullName().' گرفته شد.');
    }

    /**
     * Give super admin permission. Only the owner can do this.
     */
    public function giveSuperAdmin(User $user)
    {
        if ($user->isSuperAdmin()) {
            return back()->with('success', 'این کاربر از قبل مدیر ارشد است.');
        }

        // A super admin gets full access, so the admin row is no longer needed.
        Admin::where('user_id', $user->id)->delete();

        $superAdmin = SuperAdmin::withTrashed()->firstOrNew(['user_id' => $user->id]);
        $superAdmin->is_owner = false;
        $superAdmin->deleted_at = null;
        $superAdmin->save();

        return back()->with('success', 'دسترسی مدیر ارشد به '.$user->fullName().' داده شد.');
    }

    /**
     * Take super admin permission. Only the owner can do this, and the owner
     * role itself cannot be taken.
     */
    public function removeSuperAdmin(User $user)
    {
        if ($user->isOwner()) {
            return back()->with('success', 'مالک سایت قابل تغییر نیست.');
        }

        $superAdmin = SuperAdmin::where('user_id', $user->id)->first();

        if (! $superAdmin) {
            return back()->with('success', 'این کاربر مدیر ارشد نیست.');
        }

        $superAdmin->delete();

        return back()->with('success', 'دسترسی مدیر ارشد از '.$user->fullName().' گرفته شد.');
    }
}
