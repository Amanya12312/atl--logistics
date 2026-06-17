<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Courier\StoreCourierRequest;
use App\Http\Requests\Admin\Courier\UpdateCourierRequest;
use App\Models\Courier;
use App\Models\City;
use App\Models\CityZone;
use App\Models\Region;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class CourierController extends Controller
{
    public function index()
    {
        $couriers = Courier::with('user', 'city.region', 'zone')
            ->latest()
            ->paginate(15);

        return view('admin.couriers.index', compact('couriers'));
    }

    public function create()
    {
        $regions = Region::orderBy('name')->get();
        // города и зоны подгружаются через API при выборе региона/города
        return view('admin.couriers.create', compact('regions'));
    }

    public function store(StoreCourierRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'password'  => Hash::make($request->password),
                'role'      => 'courier',
                'is_active' => $request->boolean('is_active'),
            ]);

            Courier::create([
                'user_id'       => $user->id,
                'city_id'       => $request->city_id,
                'zone_id'       => $request->zone_id,
                'vehicle_type'  => $request->vehicle_type,
                'is_available'  => $request->boolean('is_available'),
            ]);
        });

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Курьер создан');
    }

    public function show(Courier $courier)
    {
        $courier->load('user', 'city.region', 'zone');
        return view('admin.couriers.show', compact('courier'));
    }

    public function edit(Courier $courier)
    {
        $courier->load('user', 'city.region', 'zone');
        $regions = Region::orderBy('name')->get();
        $cities  = City::where('region_id', $courier->city->region_id)->orderBy('name')->get();
        $zones   = CityZone::where('city_id', $courier->city_id)->orderBy('name')->get();

        return view('admin.couriers.edit', compact('courier', 'regions', 'cities', 'zones'));
    }

    public function update(UpdateCourierRequest $request, Courier $courier)
    {
        DB::transaction(function () use ($request, $courier) {
            $userData = [
                'name'      => $request->name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $courier->user->update($userData);

            $courier->update([
                'city_id'      => $request->city_id,
                'zone_id'      => $request->zone_id,
                'vehicle_type' => $request->vehicle_type,
                'is_available' => $request->boolean('is_available'),
            ]);
        });

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Данные курьера обновлены');
    }

    public function destroy(Courier $courier)
    {
        DB::transaction(function () use ($courier) {
            $user = $courier->user;
            $courier->delete();
            $user->delete();
        });

        return redirect()->route('admin.couriers.index')
            ->with('success', 'Курьер удалён');
    }
}