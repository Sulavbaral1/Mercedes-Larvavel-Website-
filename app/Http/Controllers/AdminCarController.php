<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class AdminCarController extends Controller
{
    public function index()
    {
        $cars = Car::all();
        return view('admin.cars', compact('cars'));
    }

    public function create()
    {
        return view('admin.create-car');
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
    ]);

    Car::create([
        'name' => $request->name,
        'description' => $request->description,
        'price' => str_replace('$', '', $request->price),
        'image' => $request->image,
    ]);

    return redirect('/admin/cars');
}

}
