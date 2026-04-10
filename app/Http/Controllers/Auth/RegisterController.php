<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register'); // Menampilkan halaman register
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'member',
        ]);

        Auth::login($user);
        
        $request->session()->regenerate();
        $request->session()->put('login_status', 'success');
        $request->session()->save(); 

        return redirect()->to('/user/dashboard');
    }

    public function edit()
    {
        return view('auth.settings');
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // LOGIKA UPDATE PROFILE & FOTO
        if ($request->update_type == 'profile') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            if ($request->hasFile('avatar')) {
                // Hapus foto lama jika ada
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }
                
                // Simpan foto baru
                $path = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $path;
            }

            $user->name = $request->name;
            $user->email = $request->email;
            $user->save();

            return back()->with('success_profile', 'Profil & Foto berhasil diperbarui!');
        }
        
        // LOGIKA UPDATE PASSWORD (Agar tidak blank putih)
        if ($request->update_type == 'password') {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:8|confirmed',
            ]);

            // Cek apakah password lama cocok
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
            }

            // Update password baru
            $user->password = Hash::make($request->new_password);
            $user->save();

            return back()->with('success_password', 'Password berhasil diganti!');
        }

        // Jika tidak masuk ke kondisi manapun, tetap kembalikan ke halaman sebelumnya
        return back();
    }
}