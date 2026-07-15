<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class CourierController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['tenant', 'details.fruit'])
            ->where('kurir_id', auth()->id())
            ->latest()
            ->get();

        return view('kurir.dashboard', compact('shipments'));
    }

    public function uploadPhoto(Shipment $shipment)
    {
        if ($shipment->kurir_id !== auth()->id()) abort(403);
        return view('kurir.shipments.upload', compact('shipment'));
    }

    public function storePhoto(Request $request, Shipment $shipment)
    {
        if ($shipment->kurir_id !== auth()->id()) abort(403);

        $request->validate([
            'foto_bukti' => 'required|image|max:2048'
        ]);

        $path = $request->file('foto_bukti')->store('bukti_pengiriman', 'public');

        $shipment->update([
            'foto_bukti' => $path
        ]);

        return redirect()->route('kurir.dashboard')->with('success', 'Bukti pengiriman berhasil diunggah.');
    }
}
