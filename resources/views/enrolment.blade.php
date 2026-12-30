
@extends('layouts.app')

@section('title', 'Enrolment Guide | EduBridge')

@section('content')

<section class="page-header">
    <span class="eyebrow">GETTING STARTED</span>
    <h1>Enrolment Guide</h1>
    <p>General steps to help you understand the enrolment process.</p>
</section>

<section class="page-content">

    <div class="panel">
        <h3>01. Find a Learning Centre</h3>
        <p>Explore centres that may offer the education level you need.</p>
    </div>

    <div class="panel">
        <h3>02. Check the Requirements</h3>
        <p>Review the centre's published enrolment information.</p>
    </div>

    <div class="panel">
        <h3>03. Contact the Centre</h3>
        <p>Ask about current classes, fees, documents and availability.</p>
    </div>

    <div class="panel">
        <h3>04. Confirm the Process</h3>
        <p>Follow the instructions provided directly by the centre.</p>
    </div>

    <div class="notice">
        Requirements differ between centres. These steps are
        general guidance, not a guarantee of admission.
    </div>

    <a href="/centres" class="btn-primary">Find Learning Centres</a>

</section>

@endsection
