
@extends('layouts.app')

@section('title', 'Find Centres | EduBridge')

@section('content')

<section class="page-header">
    <span class="eyebrow">EXPLORE EDUCATION</span>
    <h1>Find Learning Centres</h1>
    <p>
        Explore learning centres and find education information
        based on your preferred area.
    </p>
</section>

<section class="page-content">

    <div class="search-container">

        <div class="search-heading">
            <h2>Search for a Learning Centre</h2>
            <p>Enter a centre name or select an area to get started.</p>
        </div>

        <form action="/centres" method="GET" class="search-form">

            <div class="search-field">
                <label for="search">Centre Name</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="e.g. Sample Learning Centre A"
                    value="{{ request('search') }}"
                >
            </div>

            <div class="search-field">
                <label for="area">Select Area</label>

                <select id="area" name="area">
                    <option value="">All areas</option>

                    <option value="Kuala Lumpur"
                        {{ request('area') == 'Kuala Lumpur' ? 'selected' : '' }}>
                        Kuala Lumpur
                    </option>

                    <option value="Selangor"
                        {{ request('area') == 'Selangor' ? 'selected' : '' }}>
                        Selangor
                    </option>
                </select>
            </div>

            <div class="search-actions">
                <button type="submit" class="search-button">
                    Search Centres →
                </button>

                <a href="/centres" class="clear-search">
                    Clear Filters
                </a>
            </div>

        </form>

    </div>

    <div class="results-heading">
        <div>
            <span class="eyebrow">SEARCH RESULTS</span>
            <h2>Available Learning Centres</h2>
        </div>

        <p class="result-count">
            {{ $centres->count() }} result(s) found
        </p>
    </div>

    <div class="centre-grid">

        @forelse ($centres as $centre)

            <article class="panel centre-card">

                <span class="centre-label">LEARNING CENTRE</span>

                <h3>{{ $centre['name'] }}</h3>

                <div class="centre-information">

                    <p>
                        <strong>Area</strong>
                        <span>{{ $centre['area'] }}</span>
                    </p>

                    <p>
                        <strong>Education Level</strong>
                        <span>{{ $centre['levels'] }}</span>
                    </p>

                </div>

                <a href="/centres/{{ $centre['id'] }}" class="small-link">
                    View Centre Details →
                </a>

            </article>

        @empty

            <div class="panel empty-state">

                <h3>No Learning Centres Found</h3>

                <p>
                    We could not find any matching results.
                    Try changing your search or selecting another area.
                </p>

                <a href="/centres" class="small-link">
                    View All Centres →
                </a>

            </div>

        @endforelse

    </div>

    <p class="demo-notice">
        <strong>Note:</strong> The centre information currently shown
        is demonstration data and has not been verified.
    </p>

</section>

@endsection
