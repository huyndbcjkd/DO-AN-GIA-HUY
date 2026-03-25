<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
                'unique:newsletters,email',
            ],
        ], [
            'email.unique' => 'Tài khoản nhập tin khuyến mãi đã tồn tại',
        ]);

        Newsletter::create([
            'email' => $request->email,
        ]);

        return back()->with('success', 'Đăng ký nhận tin thành công!');
    }
}
