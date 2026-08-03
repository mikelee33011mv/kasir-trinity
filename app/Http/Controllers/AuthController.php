<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function view() {
         $users = User::where('id', '!=', Auth::user()->id)->get();
        return view('admin.user', compact('users'));
    }

    public function create(Request $request) {
        $validated = Validator::make($request->all(), [
                'username' => 'required|string|max:50|unique:users,username',
                'password' => 'required|min:8',
                'role' => 'required|in:admin,kasir',
                'email' => 'nullable|email|unique:users,email|required_if:role,admin',
                'name' => 'required|max:50'
            ], [
                'password.min' => 'Password minimal 8 karakter',
                'password.required' => 'Password wajib diisi',
                'name.required' => 'Nama wajib diisi',
                'username.required' => 'Username wajib diisi',
                'email.required_if' => 'Email wajib diisi untuk role admin'
            ])->validateWithBag('createUser');

        // if($validated['role'] === 'admin' && !$validated['email']) {
        //     return redirect()->back()->withErrors(['email' => 'Email wajib diisi untuk role admin']);
        // }

        $validated['password'] = Hash::make($validated['password']);

        // dd($validated);

        User::create($validated);
        return redirect()->back()->with('success', 'Akun berhasil dibuat');
    }

    public function login(Request $request) {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if(Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
            'status' => 1
        ])) {
            $request->session()->regenerate();

            if(Auth::user()->role === 'admin') {
                return redirect('dashboard');
            }
            if(Auth::user()->role === 'kasir') {
                return redirect('kasir');
            }
        }

        return back()->withInput()->with('failed', 'login gagal, username atau password salah, atau akun belum aktif');
    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function update(Request $request, User $user){
        $validated = Validator::make(
            $request->all(),
            [
                'username' => 'required|string|max:50',
                'password' => 'nullable|min:8',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'name' => 'required|max:50'
            ],
            [
                'password.min' => 'Password minimal 8 karakter',
                'name.required' => 'Nama wajib diisi',
                'username.required' => 'Username wajib diisi'
            ]
        )->validateWithBag('editUser');
        $user->name = $validated['name'];
        $user->username = $validated['username'];

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return back()->with('success', 'User berhasil diupdate');
    }

    public function status($id) {
        $user = User::findOrFail($id);

        $user->status = $user->status === 1 ? 0 : 1;

        $user->save();

        return back()->with('success', 'Berhasil melakukan perubahan status');
    }
}
