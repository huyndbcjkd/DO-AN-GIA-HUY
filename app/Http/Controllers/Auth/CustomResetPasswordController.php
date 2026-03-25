<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CustomResetPasswordController extends Controller
{
    public function showCustomResetForm()
    {
        return view('auth.passwords.custom_reset');
    }

    public function customReset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác']);
        }
        // Kiểm tra mật khẩu mới không trùng với mật khẩu hiện tại
        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Mật khẩu mới không được trùng với mật khẩu hiện tại']);
        }
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('status', 'Đặt lại mật khẩu thành công!');
    }
}
