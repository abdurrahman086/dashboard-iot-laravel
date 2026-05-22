<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Device;
use App\Models\DeviceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDevices = Device::count();
        $totalSensors = Device::where('type', 'sensor')->count();
        $totalActuators = Device::where('type', 'actuator')->count();
        $activeDevices = Device::where('is_active', true)->count();

        $devices = Device::with('category')->get();
        $latestLogs = DeviceLog::select('device_id', DB::raw('MAX(created_at) as last_update'), DB::raw('MAX(id) as last_id'))
            ->groupBy('device_id')
            ->pluck('last_update', 'device_id');

        $deviceValues = DeviceLog::select('device_logs.*')
            ->whereIn('id', function ($q) {
                $q->select(DB::raw('MAX(id)'))
                    ->from('device_logs')
                    ->groupBy('device_id');
            })
            ->get()
            ->keyBy('device_id');

        $categories = Category::withCount('devices')->get();

        $chartData = [];
        $sensorDevices = Device::where('type', 'sensor')->where('is_active', true)->get();
        foreach ($sensorDevices as $device) {
            $logs = DeviceLog::where('device_id', $device->id)
                ->orderBy('created_at', 'asc')
                ->take(20)
                ->get();
            if ($logs->isNotEmpty()) {
                $chartData[] = [
                    'name' => $device->name,
                    'unit' => $device->unit,
                    'data' => $logs->pluck('value')->toArray(),
                    'labels' => $logs->pluck('created_at')->map(fn($d) => $d->format('H:i'))->toArray(),
                ];
            }
        }

        return view('dashboard', compact(
            'totalDevices', 'totalSensors', 'totalActuators', 'activeDevices',
            'devices', 'latestLogs', 'deviceValues', 'categories', 'chartData'
        ));
    }
}
