@extends('layouts.app')

@section('title', 'Satijournal')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Satijournal</h1>
        <p>Satijournal is one page of noticing: the date, what the body felt, and the mood you named without fixing it.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Journal</a></div>
        <ul><li><strong>Page</strong> — recorded on each journal row.</li><li><strong>Date</strong> — recorded on each journal row.</li><li><strong>Body</strong> — recorded on each journal row.</li><li><strong>Mood</strong> — recorded on each journal row.</li><li><strong>Minutes</strong> — recorded on each journal row.</li><li><strong>Private</strong> — recorded on each journal row.</li><li><strong>Words</strong> — recorded on each journal row.</li></ul>
    </div>
</section>
@endsection
