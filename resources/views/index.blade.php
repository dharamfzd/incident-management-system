@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Incidents List</span>
                    <a href="{{ route('incident.create') }}" class="btn btn-primary btn-sm">
                        Add Incident
                    </a>
                </div>

                <div class="d-flex justify-content-end">
                    <form action="{{ route('home') }}" method="GET" class="mt-3 mb-2">
                        <div class="row g-2">
                            <div class="col-auto">
                                <input type="text" name="search" class="form-control" placeholder="Search by Incident ID">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary me-3">Search</button>
                                @if(request()->has('search'))
                                    <a href="{{ route('home') }}" class="btn btn-secondary me-3">Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>Incident ID</th>
                                <th>Organization Type</th>
                                <th>Reporter Name</th>
                                <th>Reporter Email </th>
                                <th>Reporter Phone</th>
                                <th>Reported At</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($incidents as $incident)
                                <tr>
                                    <td>{{ $incident->incident_id }}</td>
                                    <td>{{ ucfirst($incident->organization_type) }}</td>
                                    <td>{{ $incident->reporter_name }}</td>
                                    <td>{{ $incident->reporter_email }}</td>
                                    <td>{{ $incident->reporter_phone }}</td>
                                    <td>{{ $incident->reported_at }}</td>
                                    <td>{{ ucfirst($incident->priority) }}</td>                                    
                                    <td>{{ ucwords(str_replace('_', ' ', $incident->status)) }}</td>
                                    <td>{{ ucfirst($incident->user->name) }}</td>
                                    <td>
                                        @if($incident->status !== 'closed')
                                            <a href="{{ route('incident.edit', $incident->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        @endif
                                        <a href="{{ route('incident.show', $incident->id) }}" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No incidents found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
