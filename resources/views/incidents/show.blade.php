@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Incident Details</span>
                    <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                        Back
                    </a>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Incident ID</dt>
                        <dd class="col-sm-9">{{ $incident->incident_id }}</dd>

                        <dt class="col-sm-3">Organization Type</dt>
                        <dd class="col-sm-9">{{ ucfirst($incident->organization_type) }}</dd>

                        <dt class="col-sm-3">Reporter Name</dt>
                        <dd class="col-sm-9">{{ $incident->reporter_name }}</dd>

                        <dt class="col-sm-3">Reporter Email</dt>
                        <dd class="col-sm-9">{{ $incident->reporter_email }}</dd>

                        <dt class="col-sm-3">Reporter Phone</dt>
                        <dd class="col-sm-9">{{ $incident->reporter_phone }}</dd>

                        <dt class="col-sm-3">Reported At</dt>
                        <dd class="col-sm-9">{{ $incident->reported_at }}</dd>

                        <dt class="col-sm-3">Priority</dt>
                        <dd class="col-sm-9">
                            <span class="badge 
                                @if($incident->priority == 'high') bg-danger
                                @elseif($incident->priority == 'medium') bg-warning 
                                @else bg-success 
                                @endif">
                                {{ ucfirst($incident->priority) }}
                            </span>
                        </dd>

                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            <span class="badge 
                                @if($incident->status == 'open') bg-primary
                                @elseif($incident->status == 'in progress') bg-info
                                @else bg-secondary 
                                @endif">
                                {{ ucfirst($incident->status) }}
                            </span>
                        </dd>
                    </dl>
                </div>
                <div class="card ">
                    <div class="card-header">
                        <span>Incident Created By Details</span>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-3">Name</dt>
                            <dd class="col-sm-9">{{ $incident->user->name }}</dd>

                            <dt class="col-sm-3">Email</dt>
                            <dd class="col-sm-9">{{ $incident->user->email }}</dd>

                            <dt class="col-sm-3">Phone Number</dt>
                            <dd class="col-sm-9">{{ $incident->user->phone_number }}</dd>

                            <dt class="col-sm-3">Address</dt>
                            <dd class="col-sm-9">{{ $incident->user->address }}</dd>

                            <dt class="col-sm-3">Pin Code</dt>
                            <dd class="col-sm-9">{{ $incident->user->pin_code }}</dd>

                            <dt class="col-sm-3">City</dt>
                            <dd class="col-sm-9">{{ $incident->user->city }}</dd>

                            <dt class="col-sm-3">State</dt>
                            <dd class="col-sm-9">{{ $incident->user->state}}</dd>

                            <dt class="col-sm-3">Country</dt>
                            <dd class="col-sm-9">{{ $incident->user->country }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
