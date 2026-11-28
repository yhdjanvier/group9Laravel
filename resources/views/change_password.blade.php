@extends('layouts.app')

@section('title', 'Change password')

@section('content')
  <main class="card">
    <h1>Change password</h1>
    <p class="sub">Logged in as <b>{{ $email }}</b></p>

    <form id="changeForm" action="{{ route('password.update') }}" method="POST" novalidate>
      @csrf
      <div class="field">
        <label for="current">Current password</label>
        <input type="password" id="current" name="current" maxlength="50" autocomplete="current-password" required>
      </div>
      <div class="field">
        <label for="password">New password</label>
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
        <label for="confirm">Confirm new password</label>
        <input type="password" id="confirm" name="confirm" maxlength="50" autocomplete="new-password" required>
      </div>
      <button type="submit" class="btn btn-primary" id="changeBtn">Change password</button>
    </form>

    <p class="msg" id="message" role="alert" hidden></p>

    <p class="links"><a href="{{ route('dashboard') }}">Back to dashboard</a></p>
  </main>
@endsection

@section('scripts')
  <script src="{{ asset('js/common.js') }}"></script>
  <script src="{{ asset('js/change.js') }}"></script>
@endsection
