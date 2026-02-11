<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DistanceController extends Controller
{
    private function calculateDistance(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2
    ): float {

        $earthRadius = 6371; // KM

        $lat1 = deg2rad($lat1);
        $lng1 = deg2rad($lng1);
        $lat2 = deg2rad($lat2);
        $lng2 = deg2rad($lng2);

        $latDiff = $lat2 - $lat1;
        $lngDiff = $lng2 - $lng1;

         $a = sin($latDiff / 2) ** 2 +
             cos($lat1) * cos($lat2) *
             sin($lngDiff / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);

        }

    public function index()
    {
        return view('distance.index');
    }

    public function calculate(Request $request)
    {
        $data = $request->validate([
            'lat1' => 'required|numeric|between:-90,90',
            'lng1' => 'required|numeric|between:-180,180',
            'lat2' => 'required|numeric|between:-90,90',
            'lng2' => 'required|numeric|between:-180,180',
        ]);

        $distance = $this->calculateDistance(
            $data['lat1'],
            $data['lng1'],
            $data['lat2'],
            $data['lng2']
        );

        return view('distance.index', compact('distance'));
    }
}
