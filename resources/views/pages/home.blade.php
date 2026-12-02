@extends('layouts.app')

@section('title', 'Checkpad')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Checkpad</h1>
        <p>Checkpad is a named checklist with ordered steps you tick, not a free-form task pile.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Checks</a>
        </div>
        <ul><li><strong>Checklist</strong> — stored on each Task Checklist record.</li><li><strong>Step</strong> — stored on each Task Checklist record.</li><li><strong>Step number</strong> — stored on each Task Checklist record.</li><li><strong>Checked</strong> — stored on each Task Checklist record.</li><li><strong>Hint</strong> — stored on each Task Checklist record.</li></ul>
    </div>
</section>
@endsection
