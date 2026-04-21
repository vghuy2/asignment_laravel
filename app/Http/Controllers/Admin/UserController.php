<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('bookings')
            ->when(request('search'), function ($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                  ->orWhere('email', 'like', '%' . request('search') . '%');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('bookings.tour');
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(\Illuminate\Http\Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:0,1',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã cập nhật quyền cho người dùng!');
    }

    public function destroy(User $user)
    {
        try {
            if ($user->id === auth()->id()) {
                return back()->with('error', 'Bạn không thể tự xóa tài khoản của mình!');
            }
            $user->delete();
            return redirect()->route('admin.users.index')
                ->with('success', 'Đã xóa người dùng thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Không thể xóa người dùng này!');
        }
    }
}
