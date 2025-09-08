@extends('backend.layouts.master')
@section('content')
@php
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

$today = Carbon::today();

$newRegistrations = DB::table('users')
    ->whereDate('created_at', $today)
    ->where('type', 'patient')
    ->count();

$todayAppointments = DB::table('appoinment_details')
    ->whereDate('appoinment_date', $today)
    ->where('status', 0)
    ->where('payment_status', 1)
    ->count();

$todayPayments = DB::table('payment_infos')
    ->whereDate('created_at', $today)
    ->where('payment_status', 1)
    ->sum('amount');

$totalPatients = DB::table('users')->where('type', 'patient')->count();
$totalDoctors = DB::table('users')->where('type', 'doctor')->count();
$totalAppointments = DB::table('appoinment_details')->count();
$totalPayments = DB::table('payment_infos')->where('payment_status', 1)->sum('amount');
@endphp

@can('dashboard')
<div class="card col-12 containing-card">
    <div class="card-header">
        <b>Todays Activity</b>
    </div>
    <div class="p-2 row">
        <div class="col-md-4 col-sm-6">
            <div class="shadow card bg-light">
                <div class="card-body">
                    <h6 class="logo-info card-title text-uppercase font-weight-bold">Today Registered</h6>
                    <p class="logo-info card-text fs-5 fw-bold">{{ $newRegistrations }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="shadow card bg-light">
                <div class="card-body">
                    <h6 class="logo-info card-title text-uppercase font-weight-bold">Today Total Appointments</h6>
                    <p class="logo-info card-text fs-5 fw-bold">{{ $todayAppointments }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="shadow card bg-light">
                <div class="card-body">
                    <h6 class="logo-info card-title text-uppercase font-weight-bold">Today Payment Received</h6>
                    <p class="logo-info card-text fs-5 fw-bold">{{ $todayPayments }} Tk</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card col-12 containing-card">
    <div class="card-header">
        <b>Total</b>
    </div>
    <div class="p-2 row">
        <div class="col-md-3 col-sm-6">
            <div class="shadow card bg-light">
                <div class="card-body">
                    <h6 class="logo-info card-title text-uppercase font-weight-bold">Total Patients</h6>
                    <p class="logo-info card-text fs-5 fw-bold">{{ $totalPatients }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="shadow card bg-light">
                <div class="card-body">
                    <h6 class="logo-info card-title text-uppercase font-weight-bold">Total Doctors</h6>
                    <p class="logo-info card-text fs-5 fw-bold">{{ $totalDoctors }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="shadow card bg-light">
                <div class="card-body">
                    <h6 class="logo-info card-title text-uppercase font-weight-bold">Total Appointments</h6>
                    <p class="logo-info card-text fs-5 fw-bold">{{ $totalAppointments }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="shadow card bg-light">
                <div class="card-body">
                    <h6 class="logo-info card-title text-uppercase font-weight-bold">Total Payment Received</h6>
                    <p class="logo-info card-text fs-5 fw-bold">{{ $totalPayments }} Tk</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection
