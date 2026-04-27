<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // Save car config in session
        $data = $request->only(['car','color','wheels','total']);
        session(['checkout' => $data]);
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $data['car'] . " Custom Build",
                    ],
                    'unit_amount' => $data['total'] * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => url('/success'),
            'cancel_url' => url('/checkout'),
        ]);

        return redirect($session->url);
    }
}
