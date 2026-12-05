<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount(['pesanan as total_pesanan', 'pesanan as total_pesanan_selesai' => function ($q) {
            $q->where('status_pesanan', 'selesai');
        }])->withSum(['pesanan as total_belanja' => function ($q) {
            $q->where('status_pesanan', 'selesai');
        }], 'total_bayar')
            ->whereHas('role', fn ($q) => $q->where('nama_role', 'pelanggan'));

        if ($request->filled('q')) {
            $s = '%'.$request->query('q').'%';
            $query->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', $s)
                    ->orWhere('username', 'like', $s)
                    ->orWhere('email', 'like', $s)
                    ->orWhere('telepon', 'like', $s);
            });
        }

        $pelanggan = $query->latest('id_user')->paginate(15)->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }
}
