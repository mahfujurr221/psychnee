@extends('backend.layouts.master')
@section('content')

<div class="p-4 shadow-lg card" style="max-width:900px; margin:auto; border-radius:15px;">
    <h3 style="color:#32a852;">Add Case Story for {{ $appointment->patient->fullName() }}</h3>
    <form action="{{ route('appointments.store-case_story') }}" method="POST">
        @csrf
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

        <div class="mb-3">
            <label class="form-label"><strong>Chief Complaint</strong></label>
            <textarea name="chief_complaint" class="form-control summernote" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>History of Present Illness</strong></label>
            <textarea name="history_present_illness" class="form-control summernote" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>History of Past Illness</strong></label>
            <textarea name="history_past_illness" class="form-control summernote" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>Family History</strong></label>
            <textarea name="family_history" class="form-control summernote" rows="2"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>Personal History</strong></label>
            <textarea name="personal_history" class="form-control summernote" rows="2"></textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><strong>Drug History</strong></label>
            <textarea name="drug_history" class="form-control summernote" rows="2"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>Premorbid Temperament</strong></label>
            <textarea name="premorbid_temperament" class="form-control summernote" rows="2"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>Mental State Examination</strong></label>
            <textarea name="mental_state_examination" class="form-control summernote" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><strong>General Examination</strong></label>
            <textarea name="general_examination" class="form-control summernote" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save Case Story</button>
    </form>
</div>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
@endpush
