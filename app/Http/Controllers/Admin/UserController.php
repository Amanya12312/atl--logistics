<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\Admin\User\StoreUserRequest;
use App\Http\Requests\Admin\User\UpdateUserRequest;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        $users = User::latest()->where('role', 'user')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create() {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request) {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->has('is_active');
        $data['phone'] = $request->input('phone');

        User::create($data);
        return redirect()->route('admin.users.index')->with('success', 'Пользователь создан');
    }

    public function edit(User $user) {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user) {
        $data = $request->validated();
        
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $request->has('is_active');
        $data['phone'] = $request->input('phone');
        $user->update($data);
        
        return redirect()->route('admin.users.index')->with('success', 'Данные обновлены');
    }

    public function destroy(User $user) {
        $user->delete();
        return back()->with('success', 'Пользователь удален');
    }
}

