@extends('layouts.app')

@section('title', 'Register')

@section('content')
  <main class="card">
    <h1>Create an account</h1>
    <p class="sub">An activation link will be sent to your email.</p>

    <form id="registerForm" action="{{ route('register.submit') }}" method="POST" novalidate>
      @csrf
      <div class="field">
        <label for="email">Email (username)</label>
        <input type="text" id="email" name="email" maxlength="100" autocomplete="off" required>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="50" autocomplete="new-password" required>
        <ul class="rules" id="rules">
          <li data-rule="length">At least 6 characters</li>
          <li data-rule="upper">An uppercase letter (A-Z)</li>
          <li data-rule="lower">A lowercase letter (a-z)</li>
          <li data-rule="number">A number (0-9)</li>
          <li data-rule="special">A special character (! @ # $ % ...)</li>
        </ul>
      </div>
      <div class="field">
        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm" maxlength="50" autocomplete="new-password" required>
      </div>
      <button type="submit" class="btn btn-primary" id="registerBtn">Register</button>
    </form>

    <p class="msg" id="message" role="alert" hidden></p>

    <p class="links"><a href="{{ route('login') }}">Already registered? Login</a></p>
  </main>
@endsection

@section('scripts')
  <script src="{{ asset('js/common.js') }}"></script>
  <script src="{{ asset('js/register.js') }}"></script>
@endsection
