<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Total Devices</p>
                        <span class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ $totalDevices }}</p>
                    <p class="mt-1 text-xs text-gray-400">Registered devices</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Sensors</p>
                        <span class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ $totalSensors }}</p>
                    <p class="mt-1 text-xs text-gray-400">Monitoring devices</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Actuators</p>
                        <span class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2zM22 6v12a2 2 0 01-2 2h-2V4h2a2 2 0 012 2z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ $totalActuators }}</p>
                    <p class="mt-1 text-xs text-gray-400">Controllable devices</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500">Active</p>
                        <span class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-gray-900">{{ $activeDevices }}</p>
                    <p class="mt-1 text-xs text-gray-400">Currently online</p>
                </div>
            </div>

            @if($categories->isNotEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8">
                    <h3 class="text-sm font-semibold text-gray-800 mb-4">Categories</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach($categories as $category)
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
                                {{ $category->name }}
                                <span class="ml-1.5 w-5 h-5 rounded-full bg-indigo-200 flex items-center justify-center text-[10px] font-bold text-indigo-700">{{ $category->devices_count }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($chartData && count($chartData) > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8">
                    <h3 class="text-sm font-semibold text-gray-800 mb-4">Sensor History</h3>
                    <div id="sensorChart" class="w-full" style="min-height: 300px;"></div>
                </div>
            @endif

            @if($devices->isNotEmpty())
                <h3 class="text-sm font-semibold text-gray-800 mb-4 px-1">Devices</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($devices as $device)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $device->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $device->category->name }}</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider {{ $device->type === 'sensor' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $device->type }}
                                </span>
                            </div>

                            @if(isset($deviceValues[$device->id]))
                                @php $log = $deviceValues[$device->id]; @endphp
                                <div class="mb-2">
                                    <span class="text-2xl font-bold text-gray-900">
                                        {{ $log->value }}
                                    </span>
                                    @if($device->unit)
                                        <span class="text-lg font-medium text-gray-500 ml-0.5">{{ $device->unit }}</span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-400">
                                    Updated {{ $latestLogs[$device->id] ? \Carbon\Carbon::parse($latestLogs[$device->id])->diffForHumans() : 'N/A' }}
                                </p>
                            @else
                                <div class="mb-2">
                                    <span class="text-sm text-gray-400">No data yet</span>
                                </div>
                                <p class="text-xs text-gray-400">Waiting for telemetry</p>
                            @endif

                            <div class="mt-3 pt-3 border-t border-gray-50 flex items-center justify-between">
                                <span class="text-xs text-gray-400 font-mono truncate max-w-[180px]">{{ $device->mqtt_topic }}</span>
                                <span class="w-2 h-2 rounded-full {{ $device->is_active ? 'bg-emerald-400' : 'bg-gray-300' }}"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-gray-500 font-medium">No devices yet</p>
                    <p class="text-gray-400 text-sm mt-1">Create your first device to start monitoring.</p>
                    @if(Auth::user()?->role === 'admin')
                        <a href="{{ route('devices.create') }}" class="inline-flex items-center mt-4 px-4 py-2 bg-indigo-600 rounded-xl text-xs font-semibold text-white hover:bg-indigo-700 transition-colors">
                            Add Device
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if($chartData && count($chartData) > 0)
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const chartData = @json($chartData);
                    const series = chartData.map(d => ({
                        name: d.name,
                        data: d.data.map(v => parseFloat(v))
                    }));
                    const labels = chartData[0]?.labels || [];

                    new ApexCharts(document.querySelector('#sensorChart'), {
                        series: series,
                        chart: {
                            type: 'line',
                            height: 300,
                            toolbar: { show: false },
                            zoom: { enabled: false },
                            fontFamily: 'Figtree, sans-serif',
                        },
                        colors: ['#4F46E5', '#059669', '#D97706', '#DC2626', '#7C3AED', '#0891B2'],
                        stroke: {
                            curve: 'smooth',
                            width: 2,
                        },
                        grid: {
                            borderColor: '#f1f5f9',
                            strokeDashArray: 4,
                        },
                        xaxis: {
                            categories: labels,
                            labels: { style: { colors: '#9ca3af', fontSize: '11px' } },
                            axisBorder: { show: false },
                            axisTicks: { show: false },
                        },
                        yaxis: {
                            labels: { style: { colors: '#9ca3af', fontSize: '11px' } },
                        },
                        legend: {
                            position: 'top',
                            horizontalAlign: 'right',
                            fontSize: '12px',
                            itemMargin: { horizontal: 10 },
                        },
                        tooltip: {
                            shared: true,
                            intersect: false,
                        },
                    }).render();
                });
            </script>
        @endpush
    @endif
</x-app-layout>
