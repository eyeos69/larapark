<?php

namespace App\Http\Controllers;

use App\Models\Rates;
use App\Models\Vehicles;
use Illuminate\Http\Request;

class VehiclesController extends Controller
{
    public function index()
    {
        $today = \Carbon\Carbon::today()->toDateString();
        $vehicles = Vehicles::where('is_parked', TRUE)
            ->orWhere('start_date', $today)
            ->orWhere('end_date', $today)
            ->orderBy('is_parked', 'desc')
            ->orderBy('start_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        return view('vehicles.index', ['vehicles' => $vehicles]);
    }

    public function create()
    {
        $types = Rates::orderBy('cost_per_hour', 'asc')->pluck('name');

        return view('vehicles.create', ['types' => $types]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'plate' => 'required',
            'start_date' => 'required',
            'start_time' => 'required',
            'created_by' => 'required'
        ]);

        $slot = $this->getAvailableSlot();

        if ($slot === null) {
            return back()->withErrors(['plate' => 'Parking is full']);
        }

        $vehicle = Vehicles::create([
            'type' => $request->type,
            'plate' => strtoupper($request->plate),
            'slot_number' => $slot,
            'start_date' => $request->start_date,
            'start_time' => $request->start_time,
            'created_by' => $request->created_by,
        ]);


        $vehicle->save();

        return redirect()->route('vehicles.index')->with('success', 'VEHICLE CREATED');
    }

    public function show(Vehicles $vehicles)
    {
        //
    }

    public function edit(Vehicles $vehicle)
    {
        $types = Rates::orderBy('cost_per_hour', 'asc')->pluck('name');

        return view('vehicles.edit', ['vehicle' => $vehicle, 'types' => $types]);
    }

    public function update(Request $request, Vehicles $vehicle)
    {
        $request->validate([
            'type' => 'required',
            'plate' => 'required',
            'start_date' => 'required',
            'start_time' => 'required',
            'created_by' => 'required'
        ]);

        $vehicle->update([
            'type' => $request->type,
            'plate' => strtoupper($request->plate),
            'start_date' => $request->start_date,
            'start_time' => $request->start_time,
            'created_by' => $request->created_by,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'VEHICLE EDITED');
    }

    public function destroy(Vehicles $vehicle)
    {
        $vehicle->delete();

        return back()->with('deleted', 'VEHICLE DELETED');
    }

    public function dashboard()
{
    $TOTAL_SLOTS = config('parking.total_slots');

    $vehicles_count = Vehicles::count();
    $active_count = Vehicles::where('is_parked', 1)->count();
    $money_count = Vehicles::where('is_parked', 0)->sum('final_cost');

    $slots_available = $TOTAL_SLOTS - $active_count;

    return view('dashboard', [
        'vehicles_count' => $vehicles_count,
        'active_count' => $active_count,
        'money_count' => $money_count,
        'slots_available' => $slots_available,
        'total_slots' => $TOTAL_SLOTS,
    ]);
}
    public function close(Request $request)
    {
        $vehicle = Vehicles::find($request->id);
        $type = $vehicle->type;
        $cost = Rates::where('name', $type)->value('cost_per_hour');

        // Asegurar que total_time no tiene AM/PM y está en el formato correcto
        $total_time = $request->total_time; // Se recibe en HH:MM:SS
        list($hours, $minutes, $seconds) = explode(':', $total_time);

        // Convert total time to seconds
        $total_seconds = ((int)$hours * 3600) + ((int)$minutes * 60) + (int)$seconds;

        // Always charge at least 1 hour if time > 0
        $charged_hours = ceil($total_seconds / 3600);

        // Calculate total cost
        $total_cost = $charged_hours * $cost;

        $vehicle->update([
            'end_date' => $request->end_date,
            'end_time' => $request->end_time,
            'total_time' => $total_time,
            'final_cost' => $total_cost,
            'is_parked' => 0,
            'slot_number' => null,
        ]);
        

        return back()->with('success', 'MARKED EXIT');
    }
    private function getAvailableSlot()
    {
    $totalSlots = config('parking.total_slots');

    $usedSlots = Vehicles::where('is_parked', 1)
        ->whereNotNull('slot_number')
        ->pluck('slot_number')
        ->toArray();

    for ($i = 1; $i <= $totalSlots; $i++) {
        if (!in_array($i, $usedSlots)) {
            return $i;
        }
    }

    return null; // parking full
    }

}
