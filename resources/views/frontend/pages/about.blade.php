@extends('frontend.layouts.master')

@section('content')
<div class="py-5 about-us-page">
    <div class="container">
        <!-- Page Header -->
        <div class="mb-5 text-center">
            <h1 class="display-4">{{ $aboutUs->title??'' }}</h1>
            @if ($aboutUs->sub_title??'')
                <p class="lead text-muted">{{ $aboutUs->sub_title??'' }}</p>
            @endif
        </div>

        <!-- Short Description -->
        @if ($aboutUs->short_description??'')
            <div class="mb-4 text-center short-description">
                <p>{{ $aboutUs->short_description?? ''}}</p>
            </div>
        @endif

        <!-- Main Description -->
        <div class="mb-5 main-description">
            <h2>About Us</h2>
            <p>{!!$aboutUs->description??''!!}</p>
        </div>

    </div>
</div>
@endsection
