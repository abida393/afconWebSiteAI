<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = \App\Models\City::where('name', '!=', 'TBD City')
            ->with(['stadiums', 'touristSpots'])
            ->get();
        return view('cities', compact('cities'));
    }
}
