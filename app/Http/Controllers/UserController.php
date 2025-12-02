<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
// Hapus Redirect karena tidak akan digunakan di metode register
// use Illuminate\Support\Facades\RedirectResponse;
// use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // ... (metode index, login, logout tetap sama) ...
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['password' => 'Email and Password does not match']);
    }

    public function regist()
    {
        // Pastikan nama view ini sesuai dengan file blade Anda, misal 'user_management'
        $users = User::all();
        return view('register', compact('users')); // 'register' adalah nama file blade.
    }

    /**
     * Handle user registration via AJAX.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        // Validasi bisa dibuat lebih spesifik
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role'     => 'required|string', // Sesuaikan validasi jika perlu
            'division' => 'required|string', // Misal: exists:divisions,name
        ]);

        // Jika validasi gagal, kembalikan response JSON dengan status 422
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Buat user baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'division' => $request->division,
        ]);

        // Jika berhasil, kembalikan response JSON dengan data user baru
        return response()->json([
            'success' => 'New User Has Been Registered!',
            'user'    => $user
        ]);
    }

    /**
     * Update user's password via AJAX.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePassword(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['success' => 'Password updated successfully!']);
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id), // Abaikan email user ini saat cek unique
            ],
            'role'     => 'required|string',
            'division' => 'required|string',
            'password' => 'nullable|string|min:8|confirmed', // Password opsional
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Siapkan data untuk update
        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'division' => $request->division,
        ];

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'success' => 'User updated successfully!',
            'user'    => $user->fresh() // Ambil data user yang terbaru
        ]);
    }


    /**
     * Remove the specified user from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(User $user)
    {
        // Optional: Tambahkan pengecekan agar pengguna tidak bisa menghapus dirinya sendiri
        if (Auth::id() === $user->id) {
            return response()->json(['error' => 'You cannot delete yourself.'], 403);
        }

        $user->delete();

        return response()->json(['success' => 'User has been deleted!']);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showChangePasswordForm()
    {
        return view('change-password');
    }

    public function updateUserPassword(Request $request)
    {

        $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);


        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);


        return back()->with('success', 'Password changed successfully!');
    }
}
