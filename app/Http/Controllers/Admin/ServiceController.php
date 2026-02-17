<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ServiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST SERVICE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $services = Service::latest()->get();

        $totalService = $services->count();

        // ✅ FIX DI SINI (bukan service_date)
        $todayOmzet = Service::whereDate('date', Carbon::today())
                            ->sum('price');

        $proses  = Service::where('status', 'Proses')->count();
        $selesai = Service::where('status', 'Selesai')->count();

        return view('admin.services', compact(
            'services',
            'totalService',
            'todayOmzet',
            'proses',
            'selesai'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE SERVICE BARU
    |--------------------------------------------------------------------------
    */
    public function store(Request $r)
    {
        $r->validate([
            'user'   => 'required|string|max:255',
            'phone'  => 'required|string|max:20',
            'tech'   => 'required|string|max:255',
            'price'  => 'required|numeric|min:0',
            'date'   => 'required|date',
        ]);

        $code = 'SRV-' . now()->format('YmdHis');

        // ✅ FIX SEMUA FIELD DISAMAKAN DENGAN DATABASE
        Service::create([
            'code'     => $code,
            'user'     => $r->user,
            'phone'    => $r->phone,
            'tech'     => $r->tech,
            'problem'  => $r->problem,
            'price'    => $r->price,
            'garansi'  => $r->garansi,
            'date'     => $r->date,
            'status'   => $r->status ?? 'Proses',
            'payment'  => $r->payment ?? 'cash',
            'complain' => false,
        ]);

        return back()->with('success', 'Service berhasil ditambahkan');
    }
}
