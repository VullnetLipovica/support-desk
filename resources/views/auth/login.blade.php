@extends('layouts.app')

@section('title', 'Log in | Relay')

@section('content')
    <section class="auth-wrap">
        <div class="auth-aside"><p class="eyebrow">Pick up the conversation</p><h1>We're right here.</h1><p>Log in to check an update, send a reply, or open a new request.</p><span class="aside-spark">↗</span></div>
        <div class="auth-panel"><p class="eyebrow">Your Relay account</p><h2>Welcome back.</h2><p class="muted">Let's get you where you need to go.</p>
            <form method="POST" action="{{ route('login.store') }}" class="form-stack">
                @csrf
                <label>Email address<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>@error('email')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Password<input name="password" type="password" autocomplete="current-password" required>@error('password')<small class="error">{{ $message }}</small>@enderror</label>
                <label class="check-row"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
                <button class="button button-full" type="submit">Log in <span aria-hidden="true">↗</span></button>
            </form>
            <p class="auth-switch">Need an account? <a href="{{ route('register') }}">Create one</a></p>
            <p class="demo-hint">Demo agent: agent@example.test · password</p>
        </div>
    </section>
@endsection
