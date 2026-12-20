<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class NetwatchController extends Controller
{
//     public function update(Request $request)
// {
//     dd($request->all());
// }
    public function update(Request $request)
    {
        if ($request->api_key !== 'NMSPOLIBAN2026') {
            abort(403);
        }

        $device = Device::where(
            'ip_address',
            $request->ip_address
        )->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device not found.'
            ], 404);
        }

        DB::transaction(function () use ($device, $request) {

            $oldStatus = $device->status;
            $newStatus = strtolower($request->status);

            // Update device
            $device->update([
                'status'       => $newStatus,
                'hostname'     => $request->hostname,
                'last_seen_at' => now()
            ]);

            /*
             |--------------------------------------------------------------------------
             | Jika status berubah
             |--------------------------------------------------------------------------
             */

            if ($oldStatus !== $newStatus) {

                /*
                 |--------------------------------------------------------------------------
                 | Device DOWN
                 |--------------------------------------------------------------------------
                 */

                if ($newStatus === 'down') {

                    DeviceLog::create([
                        'device_id' => $device->id,
                        'status' => 'down',
                        'started_at' => now(),
                        'message' => 'Device is unreachable.'
                    ]);
                }

                /*
                 |--------------------------------------------------------------------------
                 | Device UP
                 |--------------------------------------------------------------------------
                 */

                if ($newStatus === 'up') {

                    $log = DeviceLog::where('device_id', $device->id)
                        ->whereNull('ended_at')
                        ->latest('started_at')
                        ->first();

                    if ($log) {

                        $endedAt = now();

                        $log->update([
                            'status' => 'up',
                            'ended_at' => $endedAt,
                            'duration_minutes' => Carbon::parse($log->started_at)
                                ->diffInMinutes($endedAt),
                            'message' => 'Device is reachable again.'
                        ]);
                    }
                }
            }
        });

        return response()->json([
            'success' => true
        ]);
    }
}