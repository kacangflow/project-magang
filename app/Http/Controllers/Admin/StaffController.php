<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $staff = Staff::with('admin')->latest()->get();
        return view('admin.settings', compact('staff'));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE (CREATE STAFF + LOGIN)
    |--------------------------------------------------------------------------
    */
    public function store(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'role' => 'required',
            'email' => 'nullable|email|unique:admins,email',
            'password' => 'nullable|min:6'
        ]);

        $adminId = null;

        // 🔥 BUAT LOGIN ACCOUNT (optional)
        if ($r->filled('email') && $r->filled('password')) {

            $admin = Admin::create([
                'name' => $r->name,
                'email' => $r->email,
                'password' => Hash::make($r->password),
                'role' => $r->role,
            ]);

            $adminId = $admin->id;
        }

        // 🔥 BUAT STAFF
        Staff::create([
            'admin_id' => $adminId,
            'name' => $r->name,
            'role' => $r->role,
            'level' => $r->role == 'kasir' ? null : $r->level,
            'commission_type' => $r->role == 'kasir' ? null : $r->commission_type,
            'commission_value' => $r->role == 'kasir' ? 0 : ($r->commission_value ?? 0),
            'status' => $r->status ?? 1,
        ]);

        return back()->with('success','Staff & akun login berhasil dibuat');
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE (EDIT STAFF + LOGIN)
    |--------------------------------------------------------------------------
    */
    public function update(Request $r, Staff $staff)
    {
        $r->validate([
            'name' => 'required',
            'role' => 'required',
            // 🔥 cegah duplicate email saat update
            'email' => 'nullable|email|unique:admins,email,' . ($staff->admin->id ?? 'NULL'),
        ]);

        /*
        |------------------------------
        | UPDATE STAFF
        |------------------------------
        */
        $staff->update([
            'name' => $r->name,
            'role' => $r->role,
            'level' => $r->role == 'kasir' ? null : $r->level,
            'commission_type' => $r->role == 'kasir' ? null : $r->commission_type,
            'commission_value' => $r->role == 'kasir' ? 0 : ($r->commission_value ?? 0),
            'status' => $r->status ?? 1,
        ]);

        /*
        |------------------------------
        | UPDATE / CREATE LOGIN
        |------------------------------
        */
        if ($r->filled('email')) {

            $admin = $staff->admin ?? new Admin();

            $admin->name = $r->name;
            $admin->email = $r->email;
            $admin->role = $r->role;

            // 🔥 hanya update password kalau diisi
            if ($r->filled('password')) {
                $admin->password = Hash::make($r->password);
            }

            $admin->save();

            $staff->update([
                'admin_id' => $admin->id
            ]);
        }

        return back()->with('success','Staff berhasil diupdate');
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy(Staff $staff)
    {
        // 🔥 hapus login otomatis
        if ($staff->admin) {
            $staff->admin->delete();
        }

        $staff->delete();

        return back()->with('success','Staff dihapus');
    }


    /*
    |--------------------------------------------------------------------------
    | TOGGLE STATUS
    |--------------------------------------------------------------------------
    */
    public function toggle(Staff $staff)
    {
        $staff->update([
            'status' => !$staff->status
        ]);

        return back();
    }
}
