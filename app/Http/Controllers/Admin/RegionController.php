<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\Region\StoreRegionRequest;
use App\Http\Requests\Admin\Region\UpdateRegionRequest;

use App\Models\Region;

class RegionController extends Controller
{
        public function index()
        {
            $regions = Region::latest()->paginate(15);
            return view('admin.regions.index', compact('regions'));
        }
    
        public function create()
        {
            return view('admin.regions.create');
        }
    
        public function store(StoreRegionRequest $request)
        {
            Region::create($request->validated());
    
            return redirect()->route('admin.regions.index')->with('success', 'Регион "' . $request->name . '" успешно создан!');
        }
    
        public function edit(Request $request, Region $region)
        {
            return view('admin.regions.edit', compact('region'));
        }
    
        public function update(UpdateRegionRequest $request, Region $region)
        {
            $region->update($request->validated());
    
            return redirect()->route('admin.regions.index')->with('success', 'Регион "' . $region->name . '" успешно обновлен!');
        }
    
        public function destroy(Region $region)
        {
            $region->delete();
            return back()->with('success', 'Регион "' . $region->name . '" успешно удален!');
        }
}
