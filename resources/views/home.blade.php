@extends('layouts.app')

@section('title', 'Relay | Support that moves things forward')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span> A calmer way to get help</p>
            <h1>Good support is a <em>conversation.</em></h1>
            <p class="hero-text">Get the right people in the loop, keep every detail in one place, and move from stuck to sorted without the back-and-forth.</p>
            <a class="button" href="{{ auth()->check() ? route('tickets.index') : route('register') }}">Start a conversation <span aria-hidden="true">↗</span></a>
            <div class="hero-note"><span class="live-dot"></span> Real people, ready to help</div>
        </div>
        <div class="hero-art" aria-label="Illustration of connected support conversations">
            <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
            <div class="orbit-center"><span>r.</span></div>
            <div class="orbit-node node-one"><b>✓</b><span>Issue resolved</span></div>
            <div class="orbit-node node-two"><b>↗</b><span>Right team</span></div>
            <div class="orbit-node node-three"><b>•••</b><span>In conversation</span></div>
            <div class="art-caption">Everything<br>in one place.</div>
            <div class="art-label">RELAY SUPPORT / 01</div>
        </div>
    </section>

    <section class="trust-row"><span>LESS CHASING, MORE SOLVING</span><span>01 &nbsp; Tell us what happened</span><span>02 &nbsp; Talk with an expert</span><span>03 &nbsp; Get back to it</span></section>

    <section class="section">
        <div class="section-heading"><div><p class="eyebrow">Help, without the hassle</p><h2>One thread. Real progress.</h2></div><p>Share the full picture once. Your conversation stays organized from first hello to final resolution.</p></div>
        <div class="feature-grid">
            <article class="feature-card"><span class="feature-number">01</span><div class="feature-icon">⌁</div><h3>Keep the context</h3><p>Messages, updates, and next steps stay together in one clear ticket.</p></article>
            <article class="feature-card feature-highlight"><span class="feature-number">02</span><div class="feature-icon">↗</div><h3>Find the right person</h3><p>Our team can assign, prioritize, and respond without losing your place.</p></article>
            <article class="feature-card"><span class="feature-number">03</span><div class="feature-icon">✳</div><h3>Know what's next</h3><p>See live status updates, reply when you need to, and close the loop.</p></article>
        </div>
    </section>

    <section class="closing"><p class="eyebrow">No hoops. No guesswork.</p><h2>Let's get you moving again.</h2><a class="button button-light" href="{{ auth()->check() ? route('tickets.index') : route('register') }}">Open a support ticket <span aria-hidden="true">↗</span></a></section>
@endsection
