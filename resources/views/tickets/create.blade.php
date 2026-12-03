@extends('layouts.app')

@section('title', 'New support ticket | Relay')

@section('content')
    <section class="page-heading"><a class="back-link" href="{{ route('tickets.index') }}">← Back to workspace</a><p class="eyebrow">We're listening</p><h1>Start a conversation.</h1><p>Tell us what happened. The more context you share, the faster we can get you sorted.</p></section>
    <section class="create-layout">
        <div class="create-intro"><span class="create-icon">✳</span><h2>A good first message goes a long way.</h2><p>Include any steps you've already tried and what you expected to happen. Your message is only visible to you and our support team.</p><div class="response-note"><span class="live-dot"></span><span><strong>We keep an eye on things.</strong><br>You'll get status updates right here.</span></div></div>
        <div class="create-panel"><form method="POST" action="{{ route('tickets.store') }}" class="form-stack">
            @csrf
            <label>What can we help with?<input name="subject" type="text" maxlength="160" value="{{ old('subject') }}" placeholder="A short summary of the issue" required>@error('subject')<small class="error">{{ $message }}</small>@enderror</label>
            <label>Choose a category<select name="category" required><option value="">Select a category</option>@foreach (['account' => 'Account access', 'billing' => 'Billing', 'technical' => 'Technical issue', 'product' => 'Product question', 'other' => 'Something else'] as $value => $label)<option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>@endforeach</select>@error('category')<small class="error">{{ $message }}</small>@enderror</label>
            <label>Tell us a bit more<textarea name="message" rows="7" maxlength="10000" placeholder="What happened? What did you expect to happen?" required>{{ old('message') }}</textarea>@error('message')<small class="error">{{ $message }}</small>@enderror</label>
            <button class="button" type="submit">Send to support <span aria-hidden="true">↗</span></button>
        </form></div>
    </section>
@endsection
