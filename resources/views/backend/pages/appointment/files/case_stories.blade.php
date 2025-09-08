@extends('backend.layouts.master')
@section('content')

<div class="p-4 shadow-lg card position-relative" id="caseStoryCard"
     style="border-radius:15px; max-width:900px; margin:auto; background:#ffffff;">
     
    <!-- Print Button -->
    {{-- <div class="top-0 p-3 position-absolute end-0 no-print">
        <button id="printCaseStory" class="shadow-sm btn btn-success btn-sm">
            <i class="bi bi-printer"></i> Print Case Story
        </button>
    </div> --}}

    <!-- Header -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="me-3"
                 style="width:100px; height:100px; border-radius:50%; overflow:hidden; box-shadow:0 0 10px rgba(0,0,0,0.1);">
                <img src="{{ asset('uploads/' . setting()->logo) }}" alt="Psychnee Logo" class="img-fluid" style="object-fit:contain; width:100%; height:100%;">
            </div>
            <div>
                <h2 style="color:#32a852; font-weight:700; margin-bottom:5px;">{{ $appointment->doctor->fullName() }}</h2>
                <p style="margin:0; font-style:italic;">Psychiatrist</p>
            </div>
        </div>
        <div class="text-end" style="color:#32a852;">
            <p class="mb-1"><strong>Patient:</strong> {{ $appointment->patient->fullName() }}</p>
            <p class="mb-1"><strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appoinment_date)->format('D, d M Y') }}</p>
            <p class="mb-0"><strong>Appointment ID:</strong> #{{ $appointment->id }}</p>
        </div>
    </div>

    <hr style="border-top: 2px solid #32a852; margin-bottom:30px;">

    <!-- Case Story Details -->
    <div class="gap-4 d-flex">
        <!-- Left Column: Short Info -->
        <div style="width:30%; background:#e6f7ee; padding:20px; border-radius:12px; box-shadow: inset 0 0 10px rgba(50,168,82,0.1);">
            <h5 style="color:#32a852; font-weight:700; border-bottom:2px solid #32a852; padding-bottom:5px; margin-bottom:10px;">Patient Info</h5>
            <p><strong>Name:</strong> {{ $appointment->patient->fullName() }}</p>
            <p><strong>Age:</strong> {{ $appointment->patient->age ?? 'N/A' }}</p>
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appoinment_date)->format('D, d M Y') }}</p>
        </div>

        <!-- Right Column: Case Story -->
        <div class="flex-grow-1" style="padding:20px; border-radius:12px; border:1px solid #32a852; box-shadow:0 4px 12px rgba(0,0,0,0.05);">
            
            @php
                $fields = [
                    'Chief Complaint' => 'chief_complaint',
                    'History of Present Illness' => 'history_present_illness',
                    'History of Past Illness' => 'history_past_illness',
                    'Family History' => 'family_history',
                    'Personal History' => 'personal_history',
                    'Drug History' => 'drug_history',
                    'Premorbid Temperament' => 'premorbid_temperament',
                    'Mental State Examination' => 'mental_state_examination',
                    'General Examination' => 'general_examination',
                ];
            @endphp

            @foreach($fields as $title => $field)
                <div class="mb-4">
                    <h5 style="color:#32a852;">{{ $title }}</h5>
                    <p>{!! $caseStory->$field ?? 'N/A' !!}</p>
                </div>
            @endforeach

        </div>
    </div>

    <!-- Footer -->
    <div class="mt-5 text-center" style="border-top:2px solid #32a852; padding-top:15px; color:#32a852; font-weight:600;">
        <p class="mb-0"><strong>Email:</strong> {{ setting()->email }} | <strong>Phone:</strong> {{ setting()->phone }}</p>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Print Adjustments */
    @media print {
        .no-print { display: none !important; }
        body * { visibility: hidden; }
        #caseStoryCard, #caseStoryCard * { visibility: visible; }
        #caseStoryCard { position:absolute; left:0; top:0; width:100%; }
    }

    h2, h5 { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    p { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color:#333; font-size:0.95rem; line-height:1.6; }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('printCaseStory').addEventListener('click', function() {
        window.print();
    });
</script>
@endpush
