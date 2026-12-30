
@extends('layouts.app')

@section('title', 'Home | EduBridge')

@section('content')

<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">WELCOME TO EDUBRIDGE</span>

        <h1>Find Your Path to <span>Education.</span></h1>

        <p>
            Explore learning centres and access useful information
            about education opportunities available in your area.
        </p>

        <a href="/centres" class="btn-primary">
            Find Learning Centres →
        </a>
    </div>

    <div class="hero-visual">
        <div class="hero-symbol">E</div>
        <p>Explore. Learn. Grow.</p>
    </div>
</section>

<section class="features section">
    <div class="section-heading">
        <span class="eyebrow">EXPLORE</span>
        <h2>How can we help you?</h2>
        <p>Find the education information you need.</p>
    </div>

    <div class="feature-container">

        <article class="feature-card">
            <div class="feature-icon">⌕</div>
            <h3>Learning Centres</h3>
            <p>Explore centres and check the education levels they offer.</p>
            <a href="/centres">Explore Centres →</a>
        </article>

        <article class="feature-card">
            <div class="feature-icon">✓</div>
            <h3>Enrolment Guide</h3>
            <p>Understand the steps involved in contacting a learning centre.</p>
            <a href="/enrolment">View Guide →</a>
        </article>

        <article class="feature-card">
            <div class="feature-icon">⌂</div>
            <h3>Education Pathways</h3>
            <p>Learn about different education and examination pathways.</p>
            <a href="/pathways">Explore Pathways →</a>
        </article>

    </div>
</section>

<section class="about-section section">
    <div>
        <span class="eyebrow">ABOUT US</span>
        <h2>Education information made easier to find.</h2>
    </div>

    <p>
        EduBridge is an education information platform designed
        for refugee adolescents who are already residing in Malaysia.
        It brings useful information about existing learning centres
        and education opportunities together in one place.
    </p>
</section>

<section class="notice">
    <strong>Important information</strong>
    <p>
        Information on this platform should be confirmed directly
        with the relevant learning centre. EduBridge does not
        guarantee admission or provide relocation assistance.
    </p>
</section>

@endsection
