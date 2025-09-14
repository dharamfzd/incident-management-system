<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the incident list for the authenticated user.
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        // Start a query with eager loading of the related 'user'
        $query = Incident::with('user');

        // If a search term is provided, filter by exact incident ID
        if ($request->filled('search')) {
            $query->where('incident_id', $request->search);
        }

        // Only fetch incidents created by the logged-in user
        $incidents = $query->where('user_id', auth()->id())->get();

        // Return the index view with the incidents list
        return view('index', compact('incidents'));
    }
}
