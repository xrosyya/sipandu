<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VillageResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VillageController extends Controller
{
    public function updateProfile(Request $request)
    {
        $districts = [
            'Banjarnegara', 'Banjarmangu', 'Batur', 'Bawang', 'Kalibening',
            'Karangkobar', 'Madukara', 'Mandiraja', 'Pagedongan', 'Pagentan',
            'Pejawaran', 'Punggelan', 'Purwanegara', 'Purwareja Klampok', 'Rakit',
            'Sigaluh', 'Susukan', 'Wanadadi', 'Wanayasa',
        ];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'district' => ['required', Rule::in($districts)],
        ]);
        $village = $request->user()->village;
        abort_unless($village, 403);
        $village->update($data);

        return new VillageResource($village->refresh());
    }
}
