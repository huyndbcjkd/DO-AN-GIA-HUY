<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'role' => 'required|in:customer,admin',
            'is_active' => 'boolean',
        ]);

        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'Thông tin người dùng đã được cập nhật');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'kích hoạt' : 'khóa';
        return redirect()->back()->with('success', "Người dùng đã được $status");
    }

    public function destroy(User $user)
    {
        $user->cartItems()->delete();
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Người dùng đã được xóa');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $users = User::where('name', 'like', "%$query%")
            ->orWhere('email', 'like', "%$query%")
            ->paginate(15);
        
        return view('admin.users.index', compact('users', 'query'));
    }

    // Hiển thị thông tin chi tiết người dùng
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }
}
