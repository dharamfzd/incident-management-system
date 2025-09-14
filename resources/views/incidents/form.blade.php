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
                    @isset($incident->id)
                    <span>Edit Incident</span>
                    @else
                        <span>Create Incident</span>
                    @endisset
                    <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                        Back
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ isset($incident->id) ? route('incident.update') : route('incident.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">Organization Type</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="organization_type" id="enterprise" value="enterprise"
                                        {{ old('organization_type', $incident->organization_type ?? '') == 'enterprise' ? 'checked' : '' }}>                        
                                    <label class="form-check-label" for="enterprise">Enterprise</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="organization_type" id="government" value="government"
                                        {{ old('organization_type', $incident->organization_type ?? '') == 'government' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="government">Government</label>
                                </div>
                            </div>
                            @error('organization_type')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4 mb-3">
                            <label class="form-label">Reporter Name</label>
                            <input type="text" id="reporter_name" class="form-control" name="reporter_name" value="{{ old('reporter_name', $incident->reporter_name ?? '') }}" >
                            @error('reporter_name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4 mb-3">
                            <label class="form-label">Reporter Email</label>
                            <input type="text" id="reporter_email" class="form-control" name="reporter_email" value="{{ old('reporter_email', $incident->reporter_email ?? '') }}" >
                            @error('reporter_email')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4 mb-3">
                            <label class="form-label">Reporter Phone</label>
                            <input type="text" id="reporter_phone" class="form-control" name="reporter_phone" value="{{ old('reporter_phone', $incident->reporter_phone ?? '') }}" >
                            @error('reporter_phone')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select id="priority" name="priority" class="form-control" required>
                                <option value="">Select</option>
                                <option value="high" {{ old('priority', isset($incident) ? $incident->priority : '') == 'high' ? 'selected' : '' }}>High</option>
                                <option value="medium" {{ old('priority', isset($incident) ? $incident->priority : '') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="low" {{ old('priority', isset($incident) ? $incident->priority : '') == 'low' ? 'selected' : '' }}>Low</option>
                            </select>
                            @error('priority')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>



                        @isset($incident->id)
                        <input type="hidden" name="incident_id" value="{{ $incident->id }}" >
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="open" {{ old('status', isset($incident) ? $incident->status : '') == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="in_progress" {{ old('status', isset($incident) ? $incident->status : '') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="closed" {{ old('status', isset($incident) ? $incident->status : '') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                            @error('status')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        @endisset

                        <!-- Submit Or Update-->
                        @isset($incident->id)
                            <button type="submit" class="btn btn-primary">Update Incident</button>
                        @else
                        <button type="submit" class="btn btn-primary">Create Incident</button>
                        @endisset

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-script')
<script>
$(document).on('input', '#reporter_name', function () {
    let name = $(this).val().trim(); // Get and trim the reporter name  & Remove extra spaces

    if (name.length > 1) { // Only check if name is at least 2 characters
        $.ajax({
            url: "{{ route('reporter.get.info') }}",
            method: 'GET',
            data: { name: name },
            success: function (result) {
                if (result.exists) {
                    // Auto-fill form fields with existing reporter data
                    $('input[name="organization_type"][value="' + result.data.org_type + '"]').prop('checked', true);
                    $('#reporter_name').val(result.data.name);
                    $('#reporter_email').val(result.data.email);
                    $('#reporter_phone').val(result.data.phone);
                    $('#priority').val(result.data.priority);
                }
            }
        });
    }
});
</script>
@endsection