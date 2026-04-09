<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller {
    public function index() {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function toggleRole(User $user) {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя изменить свою роль!');
        }
        $user->update(['role' => $user->role === 'admin' ? 'user' : 'admin']);
        return back()->with('success', 'Роль изменена!');
    }

    public function destroy(User $user) {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя удалить себя!');
        }
        $user->delete();
        return back()->with('success', 'Пользователь удалён');
    }
}