<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Logist\StoreLogistRequest;
use App\Http\Requests\Admin\Logist\UpdateLogistRequest;
use App\Models\Logist;
use App\Models\Region;
use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class LogistController extends Controller
{
    public function index()
    {
        $logists = Logist::with('user', 'region', 'warehouse')
            ->latest()
            ->paginate(15);

        return view('admin.logists.index', compact('logists'));
    }

    public function create()
    {
        $regions = Region::orderBy('name')->get();

        return view('admin.logists.create', compact('regions'));
    }

    public function store(StoreLogistRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'password'  => Hash::make($request->password),
                'role'      => 'logist',
                'is_active' => $request->boolean('is_active'),
            ]);

            Logist::create([
                'user_id'        => $user->id,
                'region_id'      => $request->region_id,
                'warehouse_id'   => $request->warehouse_id,
                'specialization' => $request->specialization,
            ]);
        });

        return redirect()->route('admin.logists.index')
            ->with('success', 'Логист создан');
    }

    public function show(Logist $logist)
    {
        $logist->load('user', 'region', 'warehouse.city');
        return view('admin.logists.show', compact('logist'));
    }

    public function edit(Logist $logist)
    {
        $logist->load('user', 'region', 'warehouse');
        $regions = Region::orderBy('name')->get();

        return view('admin.logists.edit', compact('logist', 'regions'));
    }

    public function update(UpdateLogistRequest $request, Logist $logist)
    {
        DB::transaction(function () use ($request, $logist) {
            $userData = [
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $logist->user->update($userData);

            $logist->update([
                'region_id'      => $request->region_id,
                'warehouse_id'   => $request->warehouse_id,
                'specialization' => $request->specialization,
            ]);
        });

        return redirect()->route('admin.logists.index')
            ->with('success', 'Данные логиста обновлены');
    }

    public function destroy(Logist $logist)
    {
        DB::transaction(function () use ($logist) {
            $user = $logist->user;
            $logist->delete();
            $user->delete();
        });

        return redirect()->route('admin.logists.index')
            ->with('success', 'Логист удалён');
    }
}