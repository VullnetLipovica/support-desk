@extends('layouts.app')

@section('title', 'Create an account | Relay')

@section('content')
    <section class="auth-wrap">
        <div class="auth-aside"><p class="eyebrow">A better support experience</p><h1>Let's get this sorted.</h1><p>Set up an account so you can keep every support conversation in one place.</p><span class="aside-spark">↗</span></div>
        <div class="auth-panel"><p class="eyebrow">Get started</p><h2>Create your account.</h2><p class="muted">It only takes a moment.</p>
            <form method="POST" action="{{ route('register.store') }}" class="form-stack">
                @csrf
                <label>Your name<input name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>@error('name')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Email address<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Password<input name="password" type="password" autocomplete="new-password" required>@error('password')<small class="error">{{ $message }}</small>@enderror</label>
                <label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required></label>
                <button class="button button-full" type="submit">Create account <span aria-hidden="true">↗</span></button>
            </form>
            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
        </div>
    </section>
@endsection
