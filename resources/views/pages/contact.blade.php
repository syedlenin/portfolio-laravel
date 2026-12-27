@extends('layouts.app')

@section('title', 'Contact')
@section('meta_description', 'Get in touch about backend or full-stack development work, collaboration, or a project.')

@section('content')
@php
    $social = array_filter([
        'GitHub'   => $settings['github_url'] ?? null,
        'LinkedIn' => $settings['linkedin_url'] ?? null,
        'Facebook' => $settings['facebook_url'] ?? null,
        'X'        => $settings['twitter_url'] ?? null,
    ]);
@endphp

<header class="wrap page-head">
    <h1>Contact</h1>
    <p class="muted">For work enquiries, collaboration or questions about a project. Email is the quickest route.</p>
</header>

<section class="wrap contact-grid section-plain">
    <dl class="facts">
        @if(!empty($settings['contact_email']))
        <div>
            <dt>Email</dt>
            <dd><a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a></dd>
        </div>
        @endif
        @if(!empty($settings['contact_phone']))
        <div>
            <dt>Phone</dt>
            <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['contact_phone']) }}">{{ $settings['contact_phone'] }}</a></dd>
        </div>
        @endif
        @if(!empty($settings['location']))
        <div>
            <dt>Location</dt>
            <dd>{{ $settings['location'] }}</dd>
        </div>
        @endif
        @foreach($social as $label => $url)
        <div>
            <dt>{{ $label }}</dt>
            <dd><a href="{{ $url }}" rel="noopener me" target="_blank">{{ preg_replace('#^https?://(www\.)?#', '', rtrim($url, '/')) }}</a></dd>
        </div>
        @endforeach
    </dl>

    <form id="contactForm" class="form" action="{{ route('contact.store') }}" method="POST" data-contact-form>
        @csrf
        <div class="field-row">
            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" autocomplete="name" required minlength="2" maxlength="100" aria-describedby="error-name">
                <p class="field-error" id="error-name" hidden></p>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email" required maxlength="150" aria-describedby="error-email">
                <p class="field-error" id="error-email" hidden></p>
            </div>
        </div>

        <div class="field-row">
            <div class="field">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" required minlength="5" maxlength="200" aria-describedby="error-subject">
                <p class="field-error" id="error-subject" hidden></p>
            </div>
            <div class="field">
                <label for="phone">Phone <span class="muted">(optional)</span></label>
                <input type="tel" id="phone" name="phone" autocomplete="tel" maxlength="20" aria-describedby="error-phone">
                <p class="field-error" id="error-phone" hidden></p>
            </div>
        </div>

        <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="7" required minlength="20" maxlength="2000" aria-describedby="error-message"></textarea>
            <p class="field-error" id="error-message" hidden></p>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn" data-submit>Send message</button>
            <p class="form-status" role="status" data-form-status></p>
        </div>

        <noscript><p class="muted">The form needs JavaScript. You can also email me directly.</p></noscript>
    </form>
</section>
@endsection
