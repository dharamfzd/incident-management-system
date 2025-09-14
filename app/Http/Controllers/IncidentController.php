<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Incident;

use Illuminate\Http\Request;

class IncidentController extends Controller
{
    /**
     * Show the create incident form.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('incidents.form');
    }


    /**
     * Store a new incident in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Check validate request
        $request->validate([
            'organization_type' => 'required|in:enterprise,government',
            'reporter_name' => 'required|string|max:100',
            'reporter_email' => 'required|email|max:100',
            'reporter_phone' => 'required|digits:10',
            'reporter_phone' => ['required','regex:/^[6-9]\d{9}$/'],
            'priority' => 'required|in:high,medium,low'
        ]);

        //$id = 'RMG' . rand(10000, 99999) . date('Y');

        // Create incident record
        $incident = Incident::create([
            'user_id' => Auth::id(),
            'incident_id' => Incident::generateIncidentId(),
            'organization_type' => $request->organization_type,
            'reporter_name' => $request->reporter_name,
            'reporter_email' => $request->reporter_email,
            'reporter_phone' => $request->reporter_phone,
            'reported_at' => now(),
            'priority' => $request->priority,
            'status' => 'open',
        ]);

        return redirect()->back()->with('success', 'Incident created successfully.');
    }


    /**
     * Display the details of a specific incident.
     *
     * @param  int  $id
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function show($id)
    {
        // Check authorization
        $incident = Incident::with('user')->findOrFail($id);

        if($incident->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('incidents.show', compact('incident'));
    }


    /**
     * Show the edit form for an incident.
     *
     * @param  int  $id
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Check authorization
        $incident = Incident::with('user')->findOrFail($id);

        if($incident->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('incidents.form', compact('incident'));
    }


    /**
     * Update the specified incident in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Check validate request
        $request->validate([
            'organization_type' => 'required|in:enterprise,government',
            'reporter_name' => 'required|string|max:100',
            'reporter_email' => 'required|email|max:100',
            'reporter_phone' => 'required|digits:10',
            'priority' => 'required|in:high,medium,low',
            'status' => 'required|in:open,in_progress,closed',
            'incident_id' => 'required|integer'
        ]);

        // Check authorization
        $incident = Incident::where(['id' => $request->incident_id, 'user_id' => Auth::id()])->firstOrFail();

        if($incident->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Update incident
        $incident->update([
            'organization_type' => $request->organization_type,
            'reporter_name'     => $request->reporter_name,
            'reporter_email'    => $request->reporter_email,
            'reporter_phone'    => $request->reporter_phone,
            'priority'          => $request->priority,
            'status'            => $request->status,
        ]);

        return redirect()->route('home')->with('success', 'Incident updated successfully.');
    }


    /**
     * Get previous reporter info if it exists (for auto-fill feature).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReporterInfo(Request $request)
    {
        $name = $request->name;

        // Search for reporter in current user's incidents
        $getInfo = Incident::where(['reporter_name' => $name, 'user_id' => Auth::id()])->first();

        if($getInfo) {
            return response()->json([
                'exists' => true,
                'data' => [
                    'org_type' => $getInfo->organization_type,
                    'name'     => $getInfo->reporter_name,
                    'name'     => $getInfo->reporter_name,
                    'email'    => $getInfo->reporter_email,
                    'phone'    => $getInfo->reporter_phone,
                    'priority' => $getInfo->priority
                ]
            ]);
        }

        return response()->json(['exists' => false]);
    }
}
