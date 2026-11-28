@extends('layouts.app')

@section('title', 'Login')

@section('content')
  <main class="card">
    <h1>Login</h1>
    <p class="sub">Use your email address as username.</p>

    <form id="loginForm" action="{{ route('login.submit') }}" method="POST" data-redirect="{{ route('dashboard') }}" novalidate>
      @csrf
      <div class="field">
        <label for="email">Email (username)</label>
        <input type="text" id="email" name="email" maxlength="100" autocomplete="username" required>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="50" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-primary" id="loginBtn">Login</button>
    </form>

    <p class="msg" id="message" role="alert" hidden></p>

    <p class="links">
      <a href="{{ route('register') }}">Create an account</a>
      <a href="{{ route('forgot') }}">Forgot password?</a>
    </p>
  </main>
@endsection

@section('scripts')
  <script src="{{ asset('js/common.js') }}"></script>
  <script src="{{ asset('js/login.js') }}"></script>
@endsection
