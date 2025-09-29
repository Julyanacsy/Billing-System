<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        return view('billing.index');
    }

    public function compute(Request $request)
    {
        $name = $request->input('name');
        $type = $request->input('type');
        $consumption = (float) $request->input('consumption');

        $baseBill = 0;
        $totalBill = 0;

        // Rates and charges
        switch ($type) {
            case 'Lifeline':
                $rate = 5.00;
                $fixedCharge = 0;
                $baseBill = $consumption * $rate;
                $discount = $baseBill * 0.20;
                $totalBill = $baseBill - $discount;
                break;

            case 'Regular':
                $rate = 9.50;
                $fixedCharge = 50;
                $baseBill = $consumption * $rate;
                $totalBill = $baseBill + $fixedCharge;
                break;

            case 'Commercial':
                $rate = 12.00;
                $fixedCharge = 200;
                $baseBill = $consumption * $rate;
                $discount = $baseBill * 0.05;
                $totalBill = ($baseBill + $fixedCharge) - $discount;
                break;
        }

        // Send results back to Blade
        return view('billing.index', compact('name','type','consumption','baseBill','totalBill'));
    }
}
