<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\KelolaKos;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    use KelolaKos;

    private function roleOptions(): array
    {
        if (auth()->user()->isSuperAdmin()) {
            return [
                'admin' => 'Admin',
                'pemilik' => 'Pemilik Kos',
                'pencari' => 'Pencari Kos',
            ];
        }

        return [
            'pemilik' => 'Pemilik Kos',
            'pencari' => 'Pencari Kos',
        ];
    }

    private function roleDiizinkan(): array
    {
        return array_keys($this->roleOptions());
    }

    public function index(Request $request)
    {
        $pengguna = User::query()
            ->withCount('kos')
            ->whereIn('role', auth()->user()->isSuperAdmin()
                ? ['super_admin', 'admin', 'pemilik', 'pencari']
                : ['pemilik', 'pencari'])
            ->when($request->query('q'), function ($query, $kata) {
                $query->where(function ($w) use ($kata) {
                    $w->where('name', 'like', "%{$kata}%")
                        ->orWhere('email', 'like', "%{$kata}%");
                });
            })
            ->when(
                in_array($request->query('role'), auth()->user()->isSuperAdmin()
                    ? ['super_admin', 'admin', 'pemilik', 'pencari']
                    : ['pemilik', 'pencari'], true),
                fn ($query) => $query->where('role', $request->query('role'))
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'pengguna' => $pengguna,
        ]);
    }

    public function create()
    {
        return view('admin.pengguna.create', [
            'pengguna' => new User([
                'role' => 'pencari',
                'status_akun' => 'aktif',
            ]),
            'roleOptions' => $this->roleOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in($this->roleDiizinkan())],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], $this->pesan(), $this->atribut());

        User::create($data);

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(string $pengguna)
    {
        $pengguna = User::findOrFail($pengguna);

        abort_if($pengguna->role === 'super_admin', 403);

        abort_unless(
            in_array($pengguna->role, $this->roleDiizinkan(), true),
            403
        );

        return view('admin.pengguna.edit', [
            'pengguna' => $pengguna,
            'roleOptions' => $this->roleOptions(),
        ]);
    }

    public function update(Request $request, string $pengguna)
    {
        $pengguna = User::findOrFail($pengguna);

        // Akun Super Admin tidak dikelola melalui CRUD pengguna biasa.
        abort_if($pengguna->role === 'super_admin', 403);

        abort_unless(
            in_array($pengguna->role, $this->roleDiizinkan(), true),
            403
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in($this->roleDiizinkan())],
            'status_akun' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], $this->pesan(), $this->atribut());

        // Pemilik yang masih punya kos tidak boleh diubah ke role lain.
        if ($pengguna->role === 'pemilik' && $data['role'] !== 'pemilik' && $pengguna->kos()->exists()) {
            return back()->withInput()->withErrors([
                'role' => 'Pemilik ini masih memiliki kos. Hapus atau pindahkan kosnya terlebih dahulu.',
            ]);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(string $pengguna)
    {
        $pengguna = User::findOrFail($pengguna);

        // Super Admin tidak boleh dihapus melalui CRUD ini.
        abort_if($pengguna->role === 'super_admin', 403);

        abort_unless(
            in_array($pengguna->role, $this->roleDiizinkan(), true),
            403
        );

        if ($pengguna->id === auth()->id()) {
            return back()->with('galat', 'Anda tidak bisa menghapus akun sendiri.');
        }

        if (Kos::withTrashed()->where('id_pemilik', $pengguna->id)->exists()) {
            return back()->with(
                'galat',
                'Pengguna ini masih memiliki kos. Hapus atau pindahkan kosnya terlebih dahulu, atau nonaktifkan akunnya.'
            );
        }

        // Pengguna yang masih memiliki data transaksi tidak bisa dihapus.
        try {
            $pengguna->delete();
        } catch (QueryException) {
            return back()->with(
                'galat',
                'Pengguna ini masih memiliki data terkait (misalnya booking). Nonaktifkan akunnya saja.'
            );
        }

        return redirect()->route('admin.pengguna.index')
            ->with('sukses', 'Pengguna berhasil dihapus.');
    }
}
