<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'university') {
            return redirect()->route('university.dashboard');
        }
        if (auth()->user()->role === 'bank') {
            return redirect()->route('bank.dashboard');
        }
        return view('home');
    }
}
