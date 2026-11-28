@extends('layouts.app')

@section('title', 'Activation')

@section('content')
  <main class="card">
    <h1>Account activation</h1>
    <div class="status-icon {{ $ok ? 'success' : 'fail' }}"></div>
    <p class="msg {{ $ok ? 'success' : 'fail' }}">{{ $message }}</p>
    <p class="links"><a href="{{ route('login') }}">Go to login</a></p>
  </main>
@endsection
