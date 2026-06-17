<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Region;
use App\Http\Requests\Admin\City\StoreCityRequest;
use App\Http\Requests\Admin\City\UpdateCityRequest;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('region')->paginate(15);
        return view('admin.cities.index', compact('cities'));
    }
    public function create()
    {
        $regions = Region::all();
        return view('admin.cities.create', compact('regions'));
    }
    public function store(StoreCityRequest $request)
    {
        City::create($request->validated());
        return redirect()->route('admin.cities.index')->with('success', 'Город успешно создан!');
    }
    public function edit(City $city)
    {
        $regions = Region::all();
        return view('admin.cities.edit', compact('city', 'regions'));
    }
    public function update(UpdateCityRequest $request, City $city)
    {
        $city->update($request->validated());
        return redirect()->route('admin.cities.index')->with('success', 'Город успешно обновлен!');
    }   
    public function destroy(City $city)
    {
        $city->delete();
        return back()->with('success', 'Город успешно удален!');
    }
}