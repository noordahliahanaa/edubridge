
@extends('layouts.app')

@section('title', 'Contact | EduBridge')

@section('content')

<section class="page-header">
    <span class="eyebrow">NEED MORE INFORMATION?</span>
    <h1>Contact Learning Centres</h1>
    <p>Confirm information directly with the relevant provider.</p>
</section>

<section class="page-content">

    <div class="panel">
        <h2>Before contacting a centre</h2>

        <p>Consider asking:</p>

        <ul>
            <li>Do you currently offer secondary education?</li>
            <li>What are the enrolment requirements?</li>
            <li>Are there any fees?</li>
            <li>What education or examination pathways are available?</li>
            <li>Are places currently available?</li>
        </ul>
    </div>

    <div class="panel">
        <h2>Contact Information</h2>

        <p>
            Contact details should be obtained from the official
            website or verified communication channel of each centre.
        </p>

        <a href="/centres" class="btn-primary">
            Browse Learning Centres
        </a>
    </div>

</section>

@endsection
