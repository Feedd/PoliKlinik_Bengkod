<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    public function editDokter(User $dokter)
    {
        $this->ensureRole($dokter, 'dokter');

        return view('admin.passwords.edit', [
            'user' => $dokter,
            'title' => 'Reset Password Dokter',
            'action' => route('admin.dokter.password.update', $dokter),
            'backUrl' => route('dokter.index'),
        ]);
    }

    public function updateDokter(Request $request, User $dokter)
    {
        $this->ensureRole($dokter, 'dokter');

        $this->updatePassword($request, $dokter);

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Password dokter berhasil diperbarui.');
    }

    public function editPasien(User $pasien)
    {
        $this->ensureRole($pasien, 'pasien');

        return view('admin.passwords.edit', [
            'user' => $pasien,
            'title' => 'Reset Password Pasien',
            'action' => route('admin.pasien.password.update', $pasien),
            'backUrl' => route('pasien.index'),
        ]);
    }

    public function updatePasien(Request $request, User $pasien)
    {
        $this->ensureRole($pasien, 'pasien');

        $this->updatePassword($request, $pasien);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Password pasien berhasil diperbarui.');
    }

    private function ensureRole(User $user, string $role): void
    {
        abort_unless($user->role === $role, 404);
    }

    private function updatePassword(Request $request, User $user): void
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8'],
            'password_confirmation' => ['required', 'string', 'same:password'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.string' => 'Password baru harus berupa teks.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);
    }
}
