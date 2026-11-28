@extends('layouts.app')

@section('title', 'Dashboard')
@section('body_class', 'dash')

@section('meta')
  <meta name="theme-color" content="#0a0e27">
@endsection

@section('content')
  <header class="navbar">
    <div class="brand"><span class="brand-logo">G9</span><span>Group 9</span></div>
    <div class="nav-right">
      <div class="user-chip">
        <span class="avatar">{{ strtoupper(substr(auth()->user()->email, 0, 1)) }}</span>
        <span class="chip-email">{{ auth()->user()->email }}</span>
      </div>
      <div class="btn-group">
        <a href="{{ route('password.change') }}" class="btn btn-ghost">Change password</a>
        <a href="{{ route('logout') }}" class="btn btn-ghost btn-logout">Logout</a>
      </div>
    </div>
  </header>

  <main class="dash-main">
    <section class="hero">
      <p class="eyebrow">Welcome back</p>
      <h1>Dashboard</h1>
      <p>Logged in as <b>{{ auth()->user()->email }}</b></p>
    </section>

    <section class="stats">
      <div class="stat">
        <span class="label">Total users</span>
        <span class="num" data-count="{{ $users->total() }}">{{ $users->total() }}</span>
      </div>
      <div class="stat">
        <span class="label">Shown on this page</span>
        <span class="num" data-count="{{ $users->count() }}">{{ $users->count() }}</span>
      </div>
      <div class="stat">
        <span class="label">Current page</span>
        <span class="num"><span data-count="{{ $users->currentPage() }}">{{ $users->currentPage() }}</span><small> / {{ $users->lastPage() }}</small></span>
      </div>
    </section>

    <section class="panel">
      <h2>Registered users ({{ $users->total() }})</h2>
      <div class="table-scroll">
        <table>
          <thead>
            <tr><th>#</th><th>Email (username)</th><th>Status</th><th>Registered</th></tr>
          </thead>
          <tbody>
            @foreach ($users as $row)
              <tr>
                <td>{{ $users->firstItem() + $loop->index }}</td>
                <td>
                  <div class="user-cell">
                    <span class="avatar">{{ strtoupper(substr($row->email, 0, 1)) }}</span>
                    <span>{{ $row->email }}@if ($row->id == auth()->id()) <span class="you">you</span>@endif</span>
                  </div>
                </td>
                <td>
                  @if ($row->is_active)
                    <span class="badge active">Active</span>
                  @else
                    <span class="badge pending">Not activated</span>
                  @endif
                </td>
                <td>{{ $row->created_at }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <nav class="pagination" aria-label="Pagination">
        @if ($users->currentPage() > 1)
          <a href="{{ $users->url($users->currentPage() - 1) }}">&laquo; Previous</a>
        @endif

        @for ($i = 1; $i <= $users->lastPage(); $i++)
          @if ($i == $users->currentPage())
            <span class="current">{{ $i }}</span>
          @else
            <a href="{{ $users->url($i) }}">{{ $i }}</a>
          @endif
        @endfor

        @if ($users->currentPage() < $users->lastPage())
          <a href="{{ $users->url($users->currentPage() + 1) }}">Next &raquo;</a>
        @endif
      </nav>
      <p class="small">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</p>
    </section>
  </main>
@endsection

@section('scripts')
  <script src="{{ asset('js/dashboard.js') }}"></script>
@endsection
