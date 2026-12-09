<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->filled('q') ? $request->string('q')->trim()->toString() : '';
        $status = $request->filled('status') ? $request->string('status')->toString() : 'semua';

        $query = Pegawai::query();

        if ($search !== '') {
            $keyword = '%'.$search.'%';
            $query->where(function ($q) use ($keyword): void {
                $q->where('kode_pegawai', 'like', $keyword)
                    ->orWhere('nama_pegawai', 'like', $keyword)
                    ->orWhere('jabatan', 'like', $keyword)
                    ->orWhere('telepon', 'like', $keyword);
            });
        }

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $pegawai = $query->orderBy('kode_pegawai')->paginate(15)->withQueryString();

        $latestNumber = Pegawai::query()
            ->where('kode_pegawai', 'like', 'PGW-%')
            ->pluck('kode_pegawai')
            ->map(fn (string $kode): int => (int) preg_replace('/\D+/', '', $kode))
            ->max() ?? 0;

        $suggestedKode = 'PGW-'.str_pad((string) ($latestNumber + 1), 3, '0', STR_PAD_LEFT);

        $jabatanOptions = collect([
            'Kepala Produksi & Baker',
            'Baker Donat & Roti',
            'Dekorator Cake & Tart',
            'Kasir & Admin Toko',
            'Staf Pengemasan',
            'Kurir Pengiriman',
        ])->merge(Pegawai::query()->select('jabatan')->distinct()->pluck('jabatan'))
            ->unique()
            ->sort()
            ->values();

        return view('manager.pegawai.index', compact(
            'pegawai',
            'search',
            'status',
            'suggestedKode',
            'jabatanOptions',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_pegawai' => ['required', 'string', 'max:30', Rule::unique('pegawai', 'kode_pegawai')],
            'nama_pegawai' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'tgl_masuk' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        Pegawai::create($validated);

        return redirect()->route('manager.pegawai.index')
            ->with('success', 'Data pegawai baru berhasil ditambahkan.');
    }

    public function update(Request $request, Pegawai $pegawai): RedirectResponse
    {
        $validated = $request->validate([
            'kode_pegawai' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pegawai', 'kode_pegawai')->ignore($pegawai->id_pegawai, 'id_pegawai'),
            ],
            'nama_pegawai' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'tgl_masuk' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $pegawai->update($validated);

        return redirect()->route('manager.pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $pegawai->delete();

        return redirect()->route('manager.pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
