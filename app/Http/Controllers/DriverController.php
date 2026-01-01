<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Background;

class DriverController extends Controller
{
    public function index($backgroundId)
    {
        $background = Background::findOrFail($backgroundId);
        $drivers = $background->drivers()->where('is_active', true)->get();

        return view('drivers.index', compact('background', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'background_id' => 'required|exists:backgrounds,id',
        ]);

        Driver::create($validated);

        return redirect("/drivers/{$request->background_id}");
    }

    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        $backgroundId = $driver->background_id;

        $driver->delete();

        return redirect("/drivers/{$backgroundId}");
    }
}
