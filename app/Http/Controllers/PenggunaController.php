<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\KelolaKos;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Rental;

class PenggunaController extends Controller
{
    use KelolaKos;

    private function roleOptions(): array
    {
        return [
            'pemilik' => 'Pemilik Kos',
            'pencari' => 'Pencari Kos',
        ];
    }

    private function roleDiizinkan(): array
    {
        return array_keys($this->roleOptions());
    }

    private function halamanKelolaAdmin(Request $request): bool
    {
        return auth()->user()->isSuperAdmin()
            && $request->query('role') === 'admin';
    }

    private function redirectDaftar(bool $kelolaAdmin)
    {
        return redirect()->route(
            'admin.pengguna.index',
            $kelolaAdmin ? ['role' => 'admin'] : []
        );
    }

    public function index(Request $request)
    {
        $kelolaAdmin = $this->halamanKelolaAdmin($request);

        $roles = $kelolaAdmin
            ? ['admin']
            : $this->roleDiizinkan();

        $pengguna = User::query()
            ->withCount('kos')
            ->whereIn('role', $roles)
            ->when($request->query('q'), function ($query, $kata) {
                $query->where(function ($w) use ($kata) {
                    $w->where('name', 'like', "%{$kata}%")
                        ->orWhere('email', 'like', "%{$kata}%");
                });
            })
            ->when(
                in_array($request->query('role'), $roles, true),
                fn ($query) => $query->where('role', $request->query('role'))
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'pengguna' => $pengguna,
            'kelolaAdmin' => $kelolaAdmin,
        ]);
    }

    public function create(Request $request)
    {
        $kelolaAdmin = $this->halamanKelolaAdmin($request);

        return view('admin.pengguna.create', [
            'pengguna' => new User([
                'role' => $kelolaAdmin ? 'admin' : 'pencari',
                'status_akun' => 'aktif',
            ]),
            'roleOptions' => $kelolaAdmin
                ? ['admin' => 'Admin']
                : $this->roleOptions(),
            'kelolaAdmin' => $kelolaAdmin,
        ]);
    }

    public function store(Request $request)
    {
        $kelolaAdmin = $this->halamanKelolaAdmin($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(
                $kelolaAdmin ? ['admin'] : $this->roleDiizinkan()
            )],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], $this->pesan(), $this->atribut());

        if ($kelolaAdmin) {
            $data['role'] = 'admin';
        }

        User::create($data);

        return $this->redirectDaftar($kelolaAdmin)
            ->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Request $request, string $pengguna)
    {
        $kelolaAdmin = $this->halamanKelolaAdmin($request);
        $pengguna = User::findOrFail($pengguna);

        abort_if($pengguna->role === 'super_admin', 403);

        abort_unless(
            in_array(
                $pengguna->role,
                $kelolaAdmin ? ['admin'] : $this->roleDiizinkan(),
                true
            ),
            403
        );

        return view('admin.pengguna.edit', [
            'pengguna' => $pengguna,
            'roleOptions' => $kelolaAdmin
                ? ['admin' => 'Admin']
                : $this->roleOptions(),
            'kelolaAdmin' => $kelolaAdmin,
        ]);
    }

    public function update(Request $request, string $pengguna)
    {
        $kelolaAdmin = $this->halamanKelolaAdmin($request);
        $pengguna = User::findOrFail($pengguna);

        abort_if($pengguna->role === 'super_admin', 403);

        abort_unless(
            in_array(
                $pengguna->role,
                $kelolaAdmin ? ['admin'] : $this->roleDiizinkan(),
                true
            ),
            403
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(
                $kelolaAdmin ? ['admin'] : $this->roleDiizinkan()
            )],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], $this->pesan(), $this->atribut());

        if ($kelolaAdmin) {
            $data['role'] = 'admin';
        }

        if (
            $pengguna->role === 'pemilik'
            && $data['role'] !== 'pemilik'
            && $pengguna->kos()->exists()
        ) {
            return back()->withInput()->withErrors([
                'role' => 'Pemilik ini masih memiliki kos. Hapus atau pindahkan kosnya terlebih dahulu.',
            ]);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->update($data);

        return $this->redirectDaftar($kelolaAdmin)
            ->with('sukses', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, string $pengguna)
    {
        $kelolaAdmin = $this->halamanKelolaAdmin($request);
        $pengguna = User::findOrFail($pengguna);

        abort_if($pengguna->role === 'super_admin', 403);

        abort_unless(
            in_array(
                $pengguna->role,
                $kelolaAdmin ? ['admin'] : $this->roleDiizinkan(),
                true
            ),
            403
        );

        if ($pengguna->id === auth()->id()) {
            return back()->with('galat', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // Pencari yang memiliki riwayat transaksi tidak boleh dihapus permanen.
        if ($pengguna->isPencari()) {
            $punyaRiwayatTransaksi =
                Booking::where('id_pencari', $pengguna->id)->exists()
                || Rental::where('id_pencari', $pengguna->id)->exists()
                || Payment::where('id_pencari', $pengguna->id)->exists();

            if ($punyaRiwayatTransaksi) {
                return back()->with(
                    'galat',
                    'Akun pencari ini memiliki riwayat booking, sewa, atau pembayaran. Akun hanya boleh dinonaktifkan agar riwayat transaksi tetap tersimpan.'
                );
            }
        }

        if (Kos::withTrashed()->where('id_pemilik', $pengguna->id)->exists()) {
            return back()->with(
                'galat',
                'Pengguna ini masih memiliki kos. Hapus atau pindahkan kosnya terlebih dahulu, atau nonaktifkan akunnya.'
            );
        }

        try {
            $pengguna->delete();
        } catch (QueryException) {
            return back()->with(
                'galat',
                'Pengguna ini masih memiliki data terkait (misalnya booking). Nonaktifkan akunnya saja.'
            );
        }

        return $this->redirectDaftar($kelolaAdmin)
            ->with('sukses', 'Pengguna berhasil dihapus.');
    }
}
