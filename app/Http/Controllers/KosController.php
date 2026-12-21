<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\KelolaKos;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KosController extends Controller
{
    use KelolaKos;

    public function index(Request $request)
    {
        $kos = $this->kosQuery()
            ->with('pemilik:id,name')
            ->withCount('kamar')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama_kos', 'like', '%' . $request->q . '%')
                      ->orWhere('alamat', 'like', '%' . $request->q . '%');
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status_kos', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kelola.kos.index', [
            'kos' => $kos,
            'prefix' => $this->prefix(),
            'apiError' => null,
        ]);
    }

    public function create()
    {
        return view('kelola.kos.create', [
            'kos' => new Kos([
                'jenis_kos' => 'campur',
                'status_kos' => 'draft',
            ]),
            'prefix' => $this->prefix(),
            'daftarPemilik' => $this->daftarPemilik(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            $this->aturan(),
            $this->pesan(),
            $this->atribut()
        );

        if (auth()->user()->isAdminOrSuperAdmin()) {
            $pemilikValid = User::where('id', $data['id_pemilik'])
                ->where('role', 'pemilik')
                ->where('status_akun', 'aktif')
                ->exists();

            if (! $pemilikValid) {
                return back()
                    ->withErrors(['id_pemilik' => 'Pemilik tidak valid atau tidak aktif.'])
                    ->withInput();
            }
        } else {
            $data['id_pemilik'] = auth()->id();
        }

        $kos = Kos::create($data);

        return redirect()
            ->route($this->prefix() . '.kos.show', $kos->id)
            ->with('sukses', 'Kos berhasil ditambahkan. Sekarang tambahkan kamarnya.');
    }

    public function show(string $kos)
    {
        $dataKos = $this->kosQuery()
            ->with(['pemilik', 'kamar', 'fotoKos'])
            ->findOrFail($kos);

        return view('kelola.kos.show', [
            'kos' => $dataKos,
            'prefix' => $this->prefix(),
            'apiError' => null,
        ]);
    }

    public function edit(string $kos)
    {
        $dataKos = $this->kosQuery()->findOrFail($kos);

        return view('kelola.kos.edit', [
            'kos' => $dataKos,
            'prefix' => $this->prefix(),
            'daftarPemilik' => $this->daftarPemilik(),
        ]);
    }

    public function update(Request $request, string $kos)
    {
        $dataKos = $this->kosQuery()->findOrFail($kos);

        $data = $request->validate(
            $this->aturan(),
            $this->pesan(),
            $this->atribut()
        );

        if (auth()->user()->isAdminOrSuperAdmin()) {
            $pemilikValid = User::where('id', $data['id_pemilik'])
                ->where('role', 'pemilik')
                ->where('status_akun', 'aktif')
                ->exists();

            if (! $pemilikValid) {
                return back()
                    ->withErrors(['id_pemilik' => 'Pemilik tidak valid atau tidak aktif.'])
                    ->withInput();
            }
        } else {
            unset($data['id_pemilik']);
        }

        $dataKos->update($data);

        return redirect()
            ->route($this->prefix() . '.kos.show', $dataKos->id)
            ->with('sukses', 'Data kos berhasil diperbarui.');
    }

    public function destroy(string $kos)
    {
        $dataKos = $this->kosQuery()->findOrFail($kos);

        if ($dataKos->kamar()->whereIn('status_kamar', ['terisi', 'dipesan'])->exists()) {
            return back()->with(
                'galat',
                'Kos tidak dapat dihapus karena masih memiliki kamar terisi atau dipesan.'
            );
        }

        $dataKos->delete();

        return redirect()
            ->route($this->prefix() . '.kos.index')
            ->with('sukses', 'Kos berhasil dihapus.');
    }

    public function detail(string $kos)
    {
        $dataKos = Kos::with(['pemilik', 'kamar', 'fotoKos'])
            ->where('status_kos', 'aktif')
            ->findOrFail($kos);

        return view('detail-kos', [
            'kos' => $dataKos,
            'sudahFavorit' => false,
        ]);
    }

    private function daftarPemilik()
    {
        if (! auth()->user()->isAdminOrSuperAdmin()) {
            return collect();
        }

        return User::where('role', 'pemilik')
            ->where('status_akun', 'aktif')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function aturan(): array
    {
        $aturan = [
            'nama_kos' => ['required', 'string', 'max:255'],
            'jenis_kos' => ['required', Rule::in(['putra', 'putri', 'campur'])],
            'alamat' => ['required', 'string', 'max:1000'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'aturan_kos' => ['nullable', 'string', 'max:5000'],
            'nomor_whatsapp' => ['nullable', 'string', 'max:20'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status_kos' => ['required', Rule::in(['draft', 'aktif', 'nonaktif'])],
        ];

        if (auth()->user()->isAdminOrSuperAdmin()) {
            $aturan['id_pemilik'] = ['required', 'integer', 'min:1'];
        }

        return $aturan;
    }
}
