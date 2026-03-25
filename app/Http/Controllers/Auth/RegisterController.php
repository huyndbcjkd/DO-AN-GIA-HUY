<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[^0-9]+$/', // không chứa số
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
                'regex:/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', // email phải có miền
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/', // ít nhất 1 chữ hoa
                'regex:/[a-z]/', // ít nhất 1 chữ thường
                'regex:/[0-9]/', // ít nhất 1 số
                'regex:/[^A-Za-z0-9]/', // ít nhất 1 ký tự đặc biệt
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^0[0-9]{9}$/', // đúng 10 số, bắt đầu bằng 0
            ],
        ], [
            'name.required' => 'Vui lòng nhập họ tên',
            'name.regex' => 'Họ tên không được chứa số',
            'email.required' => 'Vui lòng nhập email',
            'email.unique' => 'Email đã được đăng ký',
            'email.regex' => 'Email phải có miền hợp lệ (ví dụ: .com, .net, .org, .vn...)',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu tối thiểu 8 ký tự',
            'password.regex' => 'Mật khẩu phải có ít nhất 1 chữ hoa, 1 chữ thường, 1 số và 1 ký tự đặc biệt',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'phone.regex' => 'Số điện thoại phải đúng 10 số và bắt đầu bằng số 0',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'role' => 'customer',
            'is_active' => true,
        ]);

        auth()->login($user);

        return redirect()->route('customer.home')->with('success', 'Đăng ký thành công!');
    }
}
