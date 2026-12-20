<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\NetworkStatistic;

class UserDashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | DEVICE
        |--------------------------------------------------------------------------
        */

        $devices = Device::with([
            'building',
            'latestStatistic'
        ])->get();

        /*
        |--------------------------------------------------------------------------
        | STATUS DEVICE
        |--------------------------------------------------------------------------
        */

        $totalAP = $devices->count();

        $onlineAP = $devices
            ->where('status', 'up')
            ->count();

        $offlineAP = $devices
            ->where('status', 'down')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | NETWORK STATISTIC TERBARU
        |--------------------------------------------------------------------------
        */

        $latestStatistic = NetworkStatistic::latest()->first();

        $activeUsers = $latestStatistic?->active_users ?? 0;

        $latencyStatus = round(
            $latestStatistic?->latency ?? 0,
            1
        );

        /*
        |--------------------------------------------------------------------------
        | INTERNET STATUS
        |--------------------------------------------------------------------------
        */

        $internetStatus =
            $offlineAP > 0
                ? 'Down'
                : 'Up';

        /*
        |--------------------------------------------------------------------------
        | DEVICE LOG UNTUK ALERT
        |--------------------------------------------------------------------------
        */

        $devicesJson = $devices
            ->filter(function ($device) {
                return $device->last_seen_at && $device->last_seen_at->isToday();
            })
            ->sortBy(function ($device) {
                return $device->status == 'down' ? 0 : 1;
            })
            ->values()
            ->map(function ($device) {
                return [
                    'id' => $device->id,
                    'name' => $device->nama_device,
                    'status' => $device->status == 'up' ? 'online' : 'offline',
                    'building' => $device->building?->nama_bangunan,
                    'updated_at' => optional($device->last_seen_at)->format('d-m-Y H:i'),
                ];
            });

        return view(
            'user.dashboard.index',
            [

                /*
                |----------------------------------------------------------
                | STATUS BAR
                |----------------------------------------------------------
                */

                'internetStatus' => $internetStatus,

                'latencyStatus' => $latencyStatus,

                'activeUsers' => $activeUsers,

                /*
                |----------------------------------------------------------
                | DEVICE
                |----------------------------------------------------------
                */

                'totalAP' => $totalAP,

                'onlineAP' => $onlineAP,

                'offlineAP' => $offlineAP,

                /*
                |----------------------------------------------------------
                | ALERT DEVICE
                |----------------------------------------------------------
                */

                'devicesJson' => $devicesJson->toJson(),

            ]
        );
    }
}