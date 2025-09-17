<?php

namespace App\Http\Controllers;

use App\Http\Controllers\HomeController;
use App\Models\Category;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    public function landing()
    {
        return view('landing', [
            'title' => 'Dhamma Donation',
            'categories' => Category::all(),
            'donations' => Donation::limit(4)->latest()->get()
    ]);
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}