<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\LoyaltyPoint;
use App\Models\LoyaltyVoucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoyaltyVoucherController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalPoints = LoyaltyPoint::where('user_id', $userId)
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN type IN ('masuk', 'registrasi') THEN points
                        WHEN type = 'keluar' THEN -points
                        ELSE 0
                    END
                ), 0) as total
            ")
            ->value('total');

        $vouchers = LoyaltyVoucher::where('user_id', $userId)
            ->latest()
            ->get();

        return view('public.loyalty-vouchers.index', compact(
            'totalPoints',
            'vouchers'
        ));
    }

    public function redeem(Request $request)
    {
        $validated = $request->validate([
            'reward' => ['required', 'in:diskon5,diskon10,gratisongkir'],
        ]);

        $rewards = [
            'diskon5' => [
                'title' => 'Diskon 5%',
                'points' => 100,
                'discount_type' => 'percentage',
                'discount_value' => 5,
                'max_discount' => 10000,
            ],
            'diskon10' => [
                'title' => 'Diskon 10%',
                'points' => 200,
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'max_discount' => 20000,
            ],
            'gratisongkir' => [
                'title' => 'Gratis Ongkir',
                'points' => 150,
                'discount_type' => 'fixed',
                'discount_value' => 10000,
                'max_discount' => 10000,
            ],
        ];

        $reward = $rewards[$validated['reward']];

        DB::transaction(function () use ($reward) {
            $userId = auth()->id();

            $balance = LoyaltyPoint::where('user_id', $userId)
                ->lockForUpdate()
                ->selectRaw("
                    COALESCE(SUM(
                        CASE
                            WHEN type IN ('masuk', 'registrasi') THEN points
                            WHEN type = 'keluar' THEN -points
                            ELSE 0
                        END
                    ), 0) as total
                ")
                ->value('total');

            if ($balance < $reward['points']) {
                throw ValidationException::withMessages([
                    'reward' => 'Poin Anda belum mencukupi untuk menukarkan hadiah ini.',
                ]);
            }

            LoyaltyPoint::create([
                'user_id' => $userId,
                'order_id' => null,
                'points' => $reward['points'],
                'type' => 'keluar',
                'description' => 'Penukaran poin untuk ' . $reward['title'],
            ]);

            LoyaltyVoucher::create([
                'user_id' => $userId,
                'code' => 'KJ-' . Str::upper(Str::random(10)),
                'title' => $reward['title'],
                'discount_type' => $reward['discount_type'],
                'discount_value' => $reward['discount_value'],
                'max_discount' => $reward['max_discount'],
                'points_used' => $reward['points'],
                'expires_at' => now()->addDays(30),
                'is_used' => false,
            ]);
        });

        return redirect()
            ->route('loyalty-vouchers.index')
            ->with('success', 'Penukaran poin berhasil! Voucher Anda berlaku selama 30 hari.');
    }
}

