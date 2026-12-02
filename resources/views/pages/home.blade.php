@extends('layouts.app')

@section('title', 'Chatlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Chatlog</h1>
        <p>Chatlog keeps a chat transcript summary, the agent, and whether it was resolved.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Chats</a>
        </div>
        <ul><li><strong>Summary</strong> — stored on each Live Chat Log record.</li><li><strong>Agent</strong> — stored on each Live Chat Log record.</li><li><strong>Date</strong> — stored on each Live Chat Log record.</li><li><strong>Resolved</strong> — stored on each Live Chat Log record.</li></ul>
    </div>
</section>
@endsection
