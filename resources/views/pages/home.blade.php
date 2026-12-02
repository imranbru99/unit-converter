@extends('layouts.app')

@section('title', 'Unitdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Unitdesk</h1>
        <p>Unitdesk keeps a conversion you care about: the from value, the unit, and the result.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Convert</a>
        </div>
        <ul><li><strong>Label</strong> — stored on each Unit Converter record.</li><li><strong>From</strong> — stored on each Unit Converter record.</li><li><strong>Units</strong> — stored on each Unit Converter record.</li><li><strong>Result</strong> — stored on each Unit Converter record.</li></ul>
    </div>
</section>
@endsection
