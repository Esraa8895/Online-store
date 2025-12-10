<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{

    public function lowStock()
    {
        $alerts = Alert::with('product')
                    ->where('status', 'open')
                    ->orderBy('opened_at', 'desc')
                    ->get();

        return response()->json([
            'alerts' => $alerts
        ]);
    }

    public function close($id)
    {
        $alert = Alert::findOrFail($id);

        $alert->update([
            'status'    => 'closed',
            'closed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Alert closed successfully',
            'alert'   => $alert
        ]);
    }
}
