<?php

namespace App\Http\Controllers\Admin;

use App\Models\Storekeeper;
use App\Models\Warehouse;
use App\Models\Region;
use App\Models\User;
use App\Http\Requests\Admin\Storekeeper\StoreStorekeeperRequest;
use App\Http\Requests\Admin\Storekeeper\UpdateStorekeeperRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;

class StorekeeperController extends Controller
{
    public function index()
    {
        $storekeepers = Storekeeper::with('user', 'warehouse')
            ->latest()
            ->paginate(20);

        return view('admin.storekeepers.index', compact('storekeepers'));
    }

    public function create()
    {
        $regions = Region::orderBy('name')->get();

        return view('admin.storekeepers.create', compact('regions'));
    }

    public function store(StoreStorekeeperRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'password'  => Hash::make($request->password),
                'role'      => 'storekeeper',
                'is_active' => $request->boolean('is_active'),
            ]);

            Storekeeper::create([
                'user_id'      => $user->id,
                'warehouse_id' => $request->warehouse_id,
            ]);
        });

        return redirect()->route('admin.storekeepers.index')
            ->with('success', 'Кладовщик назначен на склад');
    }

    public function edit(Storekeeper $storekeeper)
    {
        $storekeeper->load('user', 'warehouse');
        $regions = Region::orderBy('name')->get();

        return view('admin.storekeepers.edit', compact('storekeeper', 'regions'));
    }

    public function update(UpdateStorekeeperRequest $request, Storekeeper $storekeeper)
    {
        DB::transaction(function () use ($request, $storekeeper) {
            $userData = [
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $storekeeper->user->update($userData);
            $storekeeper->update([
                'warehouse_id' => $request->warehouse_id,
            ]);
        });

        return redirect()->route('admin.storekeepers.index')
            ->with('success', 'Данные кладовщика обновлены');
    }

    public function destroy(Storekeeper $storekeeper)
    {
        $storekeeper->delete();

        return redirect()->route('admin.storekeepers.index')
            ->with('success', 'Кладовщик удален из системы');
    }
}
