<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Bagian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [
            'total_surat' => Surat::count(),
            'surat_masuk' => Surat::where('jenis', 'masuk')->count(),
            'surat_keluar' => Surat::where('jenis', 'keluar')->count(),
            'surat_baru' => Surat::where('status', 'diterima')->count(),
        ];

        if ($user->hasRole('Admin Bagian')) {
            $stats['total_surat'] = Surat::where('bagian_id', $user->bagian_id)->count();
        }

        return view('dashboard', compact('stats'));
    }
}
