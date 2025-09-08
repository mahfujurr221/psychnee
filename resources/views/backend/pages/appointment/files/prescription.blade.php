@extends('backend.layouts.master')
@section('content')

<div class="p-4 shadow-lg position-relative" id="prescriptionCard"
    style="border-radius: 15px; background: #ffffff; max-width: 900px; margin: auto;">
    <!-- Print Button (Top Right) -->
    <!-- Print Button (Top Right) -->
    <div class="no-print" style="position: absolute; top: 0px; right: 0px; z-index: 10;">
        <button id="printPrescription" class="shadow-sm btn btn-success btn-sm">
            <i class="bi bi-printer"></i> Print Prescription
        </button>
    </div>

    <!-- Header -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="me-3"
                style="width:120px; height:120px; border-radius: 50%; overflow: hidden; box-shadow: 0 0 15px rgba(0,0,0,0.1);">
                <img src="{{ asset('uploads/' . setting()->logo) }}" alt="Psychnee Logo" class="img-fluid"
                    style="height:100%; width:100%; object-fit: contain;">
            </div>
        </div>
        <div class="text-end" style="color: #32a852;">
            <h2 class="mb-1" style="font-weight:700;">{{ $appointment->doctor->fullName() }}</h2>
            <p class="mb-1" style="font-style: italic;">Psychiatrist</p>
            <p class="mb-0">Appointment ID: #{{ $appointment->id }}</p>
        </div>
    </div>
    <hr style="border-top: 2px solid #32a852; margin-bottom: 30px;">

    <!-- Body -->
    <div class="gap-4 d-flex">
        <!-- Left Column: Patient Info -->
        <div
            style="width: 30%; background: #e6f7ee; padding: 20px; border-radius: 12px; box-shadow: inset 0 0 10px rgba(50,168,82,0.1); display: flex; flex-direction: column; gap:10px;">
            <h5
                style="color: #32a852; font-weight:700; border-bottom: 2px solid #32a852; padding-bottom:5px; margin-bottom:10px;">
                Patient Info</h5>
            <div style="display:flex; flex-wrap:wrap; gap:10px; font-size:0.95rem; color:#333;">
                <span><strong>Name:</strong> {{ $appointment->patient->fullName() }}</span>
                <span><strong>Age:</strong> {{ $appointment->patient->age ?? 'N/A' }}</span>
                <span><strong>Date:</strong> {{ \Carbon\Carbon::parse($appointment->appoinment_date)->format('D, d M Y')
                    }}</span>
            </div>
        </div>

        <!-- Right Column: Prescription Details -->
        <div class="flex-grow-1"
            style="padding: 20px; border-radius: 12px; border: 1px solid #32a852; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
            <h4 style="color: #32a852; font-weight:700; margin-bottom: 15px;">Description & Advice</h4>
            <p style="line-height:1.6; color:#555; font-size:1rem;">{!!
                $appointment->prescriptions->first()->description ?? 'N/A' !!}</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-5 text-center"
        style="border-top: 2px solid #32a852; padding-top: 15px; color: #32a852; font-weight:600;">
        <p class="mb-0"><strong>Email:</strong> {{ setting()->email }} | <strong>Phone:</strong> {{ setting()->phone }}
        </p>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Print adjustments */
    @media print {
        .no-print {
            display: none !important;
        }

        body * {
            visibility: hidden;
        }

        #prescriptionCard,
        #prescriptionCard * {
            visibility: visible;
        }

        #prescriptionCard {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }

    /* Typography */
    h2,
    h4,
    h5 {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    p {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 0.95rem;
        color: #333;
    }
</style>
@endpush

@push('scripts')
<script>
    document.getElementById('printPrescription').addEventListener('click', function () {
        window.print();
    });
</script>
@endpush