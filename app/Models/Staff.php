<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin; // 🔥 WAJIB import

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'admin_id',
        'name',
        'role',
        'level',
        'commission_type',
        'commission_value',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    // Staff punya 1 akun login (admins table)
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR (Supaya bisa pakai $staff->email)
    |--------------------------------------------------------------------------
    */

    public function getEmailAttribute()
    {
        return $this->admin?->email ?? '-';
    }
}
