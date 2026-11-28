@extends('layouts.app')

@section('title', 'Forgot password')

@section('content')
  <main class="card">
    <h1>Forgot password</h1>
    <p class="sub">We will send a randomized number (5 to 20 digits) to your email. Use it as your new password.</p>

    <form id="forgotForm" action="{{ route('forgot.submit') }}" method="POST" novalidate>
      @csrf
      <div class="field">
        <label for="email">Email (username)</label>
        <input type="text" id="email" name="email" maxlength="100" autocomplete="off" required>
      </div>
      <button type="submit" class="btn btn-primary" id="forgotBtn">Send me a new password</button>
    </form>

    <p class="msg" id="message" role="alert" hidden></p>

    <p class="links"><a href="{{ route('login') }}">Back to login</a></p>
  </main>
@endsection

@section('scripts')
  <script src="{{ asset('js/common.js') }}"></script>
  <script src="{{ asset('js/forgot.js') }}"></script>
@endsection
