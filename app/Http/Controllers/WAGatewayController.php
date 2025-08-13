<?php

namespace App\Http\Controllers;

use App\Models\WAGatewaySetting;
use Illuminate\Http\Request;

class WAGatewayController extends Controller
{
    public function index()
    {
        $setting = WAGatewaySetting::first();
        return view('wa_gateway.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'api_url' => 'required|string',
            'api_key' => 'required|string',
            'sender_number' => 'required|string',
        ]);

        $setting = WAGatewaySetting::first();
        if (!$setting) {
            $setting = new WAGatewaySetting();
        }

        $setting->updateOrCreate(
            ['id' => $setting->id ?? null],
            [
                'api_url' => $request->api_url,
                'api_key' => $request->api_key,
                'sender_number' => $request->sender_number,
            ]
        );

        return redirect()->back()->with('success', 'Pengaturan WA Gateway berhasil diperbarui!');
    }
}
