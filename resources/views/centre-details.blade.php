
@extends('layouts.app')

@section('title', 'Centre Details | EduBridge')

@section('content')

<section class="page-header">
    <span class="eyebrow">CENTRE INFORMATION</span>
    <h1>{{ $centre['name'] }}</h1>
    <p>{{ $centre['area'] }}</p>
</section>

<section class="page-content">

    <div class="panel">
        <h2>About the Centre</h2>
        <p>{{ $centre['description'] }}</p>
    </div>

    <div class="panel">
        <h2>Education Information</h2>
        <p><strong>Education levels:</strong> {{ $centre['levels'] }}</p>
        <p><strong>Fees:</strong> {{ $centre['fees'] }}</p>
        <p><strong>Contact:</strong> {{ $centre['contact'] }}</p>
    </div>

    <div class="notice">
        <strong>Sample information</strong>
        <p>
            This centre is included for prototype demonstration.
            Its information has not been verified. Do not use it
            to make actual enrolment decisions.
        </p>
    </div>

    <a href="/enrolment" class="btn-primary">View Enrolment Guide</a>
    <a href="/contact" class="small-link">Contact Information →</a>

</section>

@endsection
