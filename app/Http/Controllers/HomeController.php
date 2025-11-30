<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::where('status', 'active')->take(6)->get();
        return view('public.home', compact('featuredProperties'));
    }
}
