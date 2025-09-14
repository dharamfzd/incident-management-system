<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Incident;

class IncidentController extends Controller
{
    /**
     * Display a list of incidents for the authenticated user.
     *
     * Supports optional search by exact incident ID.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try{
            // Query with related user info
            $query = Incident::with('user');
    
            // If a search term is provided by exact incident ID
            if ($request->has('search')) {
                $query->where('incident_id', $request->search);
            }
    
            // Only fetch incidents created by the logged-in user
            $incidents = $query->where('user_id', Auth::id())->get();
    
            return response()->json([
                'status'  => true,
                'message' => 'Get Incidents List',
                'incidents'    => $incidents
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Get Incidents List failed. Please try again later.'
            ], 500);
        }

    }


    /**
     * Store a newly created incident in storage.
     *
     * This method allows the authenticated user to create a new incident.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Check validate request
        $validator = Validator::make($request->all(), [
            'organization_type' => 'required|in:enterprise,government',
            'reporter_name' => 'required|string|max:255',
            'reporter_email' => 'required|email|max:255',
            'reporter_phone' => ['required','regex:/^[6-9]\d{9}$/'],
            'priority' => 'required|in:high,medium,low'
        ], [
            'reporter_phone.regex'    => 'The reporter phone number must be a valid 10 digit',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 422);
        }

        // Check if reporter_email exists in *different* organization_type
        $exists = Incident::where('reporter_email', $request->reporter_email)
                        ->where('organization_type', '!=', $request->organization_type)
                        ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'reporter_email' => 'This reporter email is already used with a different organization type.',
            ]);
        }

        try{
            DB::beginTransaction();

            $generateCode = Incident::generateIncidentId();

            // Create incident record
            $incident = Incident::create([
                'user_id' => Auth::id(),
                'incident_id' => $generateCode,
                'organization_type' => $request->organization_type,
                'reporter_name' => $request->reporter_name,
                'reporter_email' => $request->reporter_email,
                'reporter_phone' => $request->reporter_phone,
                'reported_at' => now(),
                'priority' => $request->priority,
                'status' => 'open',
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Incident created successfully',
                'incident'    => $incident
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Incident create failed. Please try again later.'
            ], 500);
        }
    }


    /**
     * Display the details of a specific incident.
     *
     * @param  int  $id  The ID of the incident
     * @return \Illuminate\Http\JsonResponse
     * 
     */
    public function show($id)
    {
        try {
            // Check authorization
            $incident = Incident::with('user')->where('id', $id)->first();
            if (!$incident) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Incident not found.'
                ], 404);
            }
    
            // Only the authenticated user can view
            if ($incident->user_id !== Auth::id()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }
    
            return response()->json([
                'status'  => true,
                'message' => 'Show specific incident',
                'incidents'    => $incident
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Show specific incident failed. Please try again later.'
            ], 500);
        }
    }


    /**
     * Retrieve the details of a specific incident.
     *
     * @param  int  $id  The ID of the incident
     * @return \Illuminate\Http\JsonResponse
     * 
     */
    public function edit($id)
    {
        try {
            // Check authorization
            $incident = Incident::with('user')->where('id', $id)->first();
            if (!$incident) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Incident not found.'
                ], 404);
            }
    
            // Only the authenticated user can edit
            if ($incident->user_id !== Auth::id()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }

            if ($incident->status == 'closed') {
                return response()->json([
                    'status'  => false,
                    'message' => 'The Incident can not editable, Status is closed.'
                ], 400);
            }
    
            return response()->json([
                'status'  => true,
                'message' => 'Edit specific incident',
                'incidents'    => $incident
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Show specific incident failed. Please try again later.'
            ], 500);
        }
    }


    /**
     * Update the specified incident in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  The ID of the incident to update
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        // Check validate request
        $validator = Validator::make($request->all(), [
            'reporter_name' => 'required|string|max:255',
            'reporter_phone' => ['required','regex:/^[6-9]\d{9}$/'],
            'priority' => 'required|in:high,medium,low',
            'status' => 'required|in:open,in_progress,closed',
        ], [
            'reporter_phone.regex'    => 'The reporter phone number must be a valid 10 digit',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 422);
        }

        try {
            // Check authorization
            $incident = Incident::where('id', $id)->first();
            if (!$incident) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Incident not found.'
                ], 404);
            }

            // Only the authenticated user can update
            if ($incident->user_id !== Auth::id()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }

            // Update incident details
            $incident->update([
                'reporter_name'     => $request->reporter_name,
                'reporter_phone'    => $request->reporter_phone,
                'priority'          => $request->priority,
                'status'            => $request->status,
            ]);

            return response()->json([
                'status'   => true,
                'message'  => 'Incident updated successfully',
                'incident' => $incident
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Update incident failed. Please try again later.'
            ], 500);
        }
        
    }


    /**
     * Get previous reporter info if it exists (for auto-fill feature).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReporterInfo(Request $request)
    {
        // Check validate request
        $validator = Validator::make($request->all(), [
            'reporter_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 422);
        }

        try {

            $name = $request->reporter_name;
            // Search for reporter in current user's incidents
            $getInfo = Incident::where(['reporter_name' => $name, 'user_id' => Auth::id()])->select('organization_type','reporter_name','reporter_email','reporter_phone','priority')->first();
            
            return response()->json([
                'status'   => true,
                'message'  => 'Auto fill reporter info',
                'data' => $getInfo
            ], 200);

        
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Auto fill reporter info failed. Please try again later.'
            ], 500);
        }
    }
}
