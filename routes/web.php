
<?php

use Illuminate\Support\Facades\Route;

$centres = [
    [
        'id' => 1,
        'name' => 'Sample Learning Centre A',
        'area' => 'Kuala Lumpur',
        'levels' => 'Secondary education',
        'fees' => 'Contact centre for details',
        'description' => 'Demonstration information only. Replace with verified centre information.',
        'contact' => 'Contact details not verified',
    ],
    [
        'id' => 2,
        'name' => 'Sample Learning Centre B',
        'area' => 'Selangor',
        'levels' => 'Primary and secondary education',
        'fees' => 'Contact centre for details',
        'description' => 'Demonstration information only. Replace with verified centre information.',
        'contact' => 'Contact details not verified',
    ],
];

Route::get('/', function () {
    return view('home');
});

Route::get('/centres', function () use ($centres) {
    $search = request('search', '');
    $area = request('area', '');

    $results = collect($centres)->filter(function ($centre) use ($search, $area) {
        $matchesSearch = $search === '' ||
            stripos($centre['name'], $search) !== false;

        $matchesArea = $area === '' ||
            $centre['area'] === $area;

        return $matchesSearch && $matchesArea;
    });

    return view('centres', ['centres' => $results]);
});

Route::get('/centres/{id}', function ($id) use ($centres) {
    $centre = collect($centres)->firstWhere('id', (int) $id);

    abort_if(!$centre, 404);

    return view('centre-details', ['centre' => $centre]);
});

Route::get('/enrolment', function () {
    return view('enrolment');
});

Route::get('/pathways', function () {
    return view('pathways');
});

Route::get('/contact', function () {
    return view('contact');
});
