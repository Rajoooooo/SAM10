<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ATMController extends Controller
{
    public function index() {
        return view('pages/index');
    }

    public function atm_withdraw(Request $request){
        $amount = (int) $request->input('amount');

        if ($amount % 100 !== 0) {
            return response()->json([
                'error' => 'Please enter a valid amount (multiples of 100).'
            ], 400);
        }

        $bills = [1000, 500, 200, 100];
        $result = [];

        for ($i = 0; $i < count($bills); $i++) {
            $bill = $bills[$i];
            $count = intdiv($amount, $bill);

            if ($count > 0) {
                $result[] = $count . ' bill of ' . $bill;
            }

            $amount = $amount % $bill;
        }

        return response()->json([
            'success' => $result
        ]);
    }
}
