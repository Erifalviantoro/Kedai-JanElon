<?php

namespace App\Http\Controllers;

use App\Models\LoyaltyPoint;

class LoyaltyPointController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Menghitung total saldo poin pelanggan.
        $totalPoints = LoyaltyPoint::where('user_id', $userId)
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN type IN ('masuk', 'registrasi')
                            THEN points
                        WHEN type = 'keluar'
                            THEN -points
                        ELSE 0
                    END
                ), 0) as total
            ")
            ->value('total');

        // Mengambil riwayat poin pelanggan.
        $history = LoyaltyPoint::where('user_id', $userId)
            ->with('order')
            ->latest()
            ->paginate(10);

        return view('public.loyalty-points.index', compact(
            'totalPoints',
            'history'
        ));
    }
}
