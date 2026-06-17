<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\CityZone\StoreCityZoneRequest;
use App\Http\Requests\Admin\CityZone\UpdateCityZoneRequest;
use App\Models\City;
use App\Models\CityZone;

class CityZoneController extends Controller
{
        public function index()
        {
           $zones = CityZone::with('city')->latest()->paginate(15);
            return view('admin.city-zones.index', compact('zones'));
        }
    
        public function create()
        {
            $cities = City::all();
            return view('admin.city-zones.create', compact('cities'));
        }
    
        public function store(StoreCityZoneRequest $request)
        {
            CityZone::create($request->validated());
            return redirect()->route('admin.city-zones.index')->with('success', 'Зона города "' . $request->name . '" успешно создана!');
        }
    
        public function edit(CityZone $zone)
        {
            $cities = City::all();
            return view('admin.city-zones.edit', compact('zone', 'cities'));
        }
    
        public function update(UpdateCityZoneRequest $request, CityZone $zone)
        {
            $zone->update($request->validated());
            return redirect()->route('admin.city-zones.index')->with('success', 'Зона города "' . $zone->name . '" успешно обновлена!');
        }
    
        public function destroy(CityZone $zone)
        {
            $zone->delete();
            return redirect()->route('admin.city-zones.index')->with('success', 'Зона города "' . $zone->name . '" успешно удалена!');
        }
}
