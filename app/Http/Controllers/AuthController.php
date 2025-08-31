<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'gender' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'skills' => 'required|array',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->mobile = $request->mobile;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $user->image = $imageName;
        }

        $user->skills = json_encode($request->skills);

        $user->role = 'user';
        $user->save();

        return redirect()->back()->with('success', 'User registered successfully!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'This email is not registered.'
            ])->onlyInput('email');
        }

        if (!\Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'The password is incorrect.'
            ])->onlyInput('email');
        }

        $remember = $request->filled('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'manager') {
            return redirect()->route('manager.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    public function adminDashboard()
    {
        return view('dashboards.admin');
    }

    public function managerDashboard()
    {
        return view('dashboards.manager');
    }

    public function userDashboard()
    {
        return view('dashboards.user');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('auth.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'gender' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id,
            'skills' => 'required|array',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->mobile = $request->mobile;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->skills = json_encode($request->skills);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $user->image = $imageName;
        }

        $user->save();

        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Profile updated successfully!');
        } elseif ($user->role == 'manager') {
            return redirect()->route('manager.dashboard')->with('success', 'Profile updated successfully!');
        } else {
            return redirect()->route('user.dashboard')->with('success', 'Profile updated successfully!');
        }
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->password = bcrypt($request->new_password);
        $user->save();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Password changed successfully!');
        } elseif ($user->role === 'manager') {
            return redirect()->route('manager.dashboard')->with('success', 'Password changed successfully!');
        } else {
            return redirect()->route('user.dashboard')->with('success', 'Password changed successfully!');
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->image && file_exists(public_path('images/' . $user->image))) {
            unlink(public_path('images/' . $user->image));
        }

        $user->delete();

        return redirect()->route('login.form')->with('success', 'Account deleted successfully.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.form');
    }
}
