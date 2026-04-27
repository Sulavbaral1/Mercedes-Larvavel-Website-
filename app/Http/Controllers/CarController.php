<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * SINGLE SOURCE OF TRUTH (IMPORTANT)
     */
  public function getCars()
{
    return [
        1 => [
            'id' => 1,
            'name' => '2025 EQB 250+ SUV',
            'price' => 53050,
            'image' => 'images/iris2.jpg',

            'type' => 'suv',

            'options' => [
                'wheels' => [
                    ['name' => 'Standard SUV Wheels', 'price' => 0],
                    ['name' => 'Off-road Wheels', 'price' => 1500],
                ],
                'packages' => [
                    ['name' => 'Adventure Package', 'price' => 2200],
                    ['name' => 'Winter Package', 'price' => 1200],
                ]
            ]
        ],

        2 => [
            'id' => 2,
            'name' => 'CLA Coupe',
            'price' => 42750,
            'image' => 'images/hmm.webp',

            'type' => 'coupe',

            'options' => [
                'wheels' => [
                    ['name' => 'Sport Coupe Wheels', 'price' => 0],
                    ['name' => 'AMG Performance Wheels', 'price' => 1800],
                ],
                'packages' => [
                    ['name' => 'AMG Night Package', 'price' => 2500],
                    ['name' => 'Sport Plus Package', 'price' => 3200],
                ]
            ]
        ]
    ];
}

    /**
     * SHOWROOM PAGE
     */
    public function index()
    {
        $cars = $this->getCars();
        return view('showroom', compact('cars'));
    }

    /**
     * DETAIL PAGE (CAR SPECIFIC)
     */
    public function details($id)
    {
        $cars = $this->getCars();

        $car = $cars[$id] ?? abort(404);

        return view('details', compact('car'));
    }

    /**
     * BUILD PAGE (CAR SPECIFIC)
     */
   public function build($id)
{
    $cars = $this->getCars();

    $car = $cars[$id] ?? abort(404);

    return view('build', compact('car'));
}

    /**
     * CHECKOUT PAGE
     */
    public function checkout(Request $request)
    {
        return view('checkout', [
            'data' => $request->all()
        ]);
    }

    /**
     * PAYMENT (Stripe redirect later)
     */
    public function payment(Request $request)
    {
        return redirect()->route('success');
    }

    /**
     * ORDER SAVE (dummy)
     */
    public function order(Request $request)
    {
        return back()->with('success', 'Order placed successfully!');
    }
}
