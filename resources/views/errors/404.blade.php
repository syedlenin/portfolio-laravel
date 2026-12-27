@extends('layouts.app')

@section('title', 'Page not found')

@section('content')
<header class="wrap page-head">
    <h1>Page not found</h1>
    <p class="muted">That address does not exist. Try the <a href="{{ route('projects.index') }}">projects</a> or go back <a href="{{ route('home') }}">home</a>.</p>
</header>
@endsection
