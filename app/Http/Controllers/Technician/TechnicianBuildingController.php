<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Building;

class TechnicianBuildingController extends Controller
{
    public function BuildingView()
    {
        $buildings = Building::with('devices')
            ->withCount('devices')
            ->get()
            ->map(function ($building) {

                $building->online_devices = $building->devices
                    ->where('status', 'up')
                    ->count();

                $building->offline_devices = $building->devices
                    ->where('status', 'down')
                    ->count();

                return $building;
            });

        return view(
            'technician.buildings.index',
            compact('buildings')
        );
    }

    public function detail($id)
    {
        $building = Building::with([
            'devices.deviceType',
            'devices.latestStatistic'
        ])->findOrFail($id);

        $totalDevices = $building->devices->count();

        $onlineDevices = $building->devices
            ->where('status', 'up')
            ->count();

        $offlineDevices = $building->devices
            ->where('status', 'down')
            ->count();

        return view(
            'technician.buildings.detail',
            compact(
                'building',
                'totalDevices',
                'onlineDevices',
                'offlineDevices'
            )
        );
    }
}