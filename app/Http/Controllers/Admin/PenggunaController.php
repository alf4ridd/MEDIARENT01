<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    /** Sesuaikan dengan nilai kolom `role` di projectmu. */
    public const ROLES = ['admin' => 'Administrator', 'peminjam' => 'Peminjam'];

    public function index(Request $request)
    {
        $pengguna = User::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('username', 'like', "%$s%")))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('admin.pengguna.create', ['pengguna' => new User(['role' => 'peminjam'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + ['password' => ['required', 'string', 'min:8']]);

        $user = new User();
        $user->forceFill([...collect($data)->except('password')->all(), 'password' => Hash::make($data['password'])])->save();

        return redirect()->route('admin.pengguna.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate($this->rules($pengguna) + ['password' => ['nullable', 'string', 'min:8']]);

        $fields = collect($data)->except('password')->all();
        if (! empty($data['password'])) {
            $fields['password'] = Hash::make($data['password']);
        }
        $pengguna->forceFill($fields)->save();

        return redirect()->route('admin.pengguna.index')->with('status', 'Data pengguna diperbarui.');
    }

    public function destroy(Request $request, User $pengguna)
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('status', 'Pengguna dihapus.');
    }

    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
        ];
    }
}