<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Contracts\Service\Attribute\Required;

class LoginController extends Controller
{
    public function index()
    {
        return view('admin.Login');
    }

    public function submit(Request $request)
    {
        $user = $request->validate([
            'email' => 'Required',
            'password' => 'Required'

        ], [
            'email.Required' => 'ایمیل الزامی است',
            'password.Required' => 'پسورد الزامی است'

        ]);
        if (Auth::attempt($user)) {
            return redirect()->route('Admin.dashboard');
        } else {
            return redirect()->back()->with('fail', 'کاربری با مشخصات فوق یافت نشد');
        }
    }

    public function destroy(Request $request)
    {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/Login'); // یا هر مسیری که صفحه ورود شماست
    }
}
