<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('category')->latest()->paginate(10);

        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('devices.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['required', 'in:sensor,actuator'],
            'mqtt_topic' => ['required', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] ??= true;

        Device::create($validated);

        return to_route('devices.index')->with('success', 'Device created successfully.');
    }

    public function show(Device $device)
    {
        $device->load('category', 'logs');

        return view('devices.show', compact('device'));
    }

    public function edit(Device $device)
    {
        $categories = Category::all();

        return view('devices.edit', compact('device', 'categories'));
    }

    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'type' => ['required', 'in:sensor,actuator'],
            'mqtt_topic' => ['required', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] ??= false;

        $device->update($validated);

        return to_route('devices.index')->with('success', 'Device updated successfully.');
    }

    public function destroy(Device $device)
    {
        $device->delete();

        return to_route('devices.index')->with('success', 'Device deleted successfully.');
    }
}
