@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow">
        <div class="card-header bg-dark text-white">
          Audio Result
        </div>

        <div class="card-body text-center">

          <audio controls class="w-100 mb-3">
            <source src="{{ asset('storage/'.$audioPath) }}">
          </audio>

          <h5>
            🎵 Duration:
            <span class="badge bg-success">
              {{ $duration ?? 'N/A' }}
            </span>
          </h5>

          <a href="{{ route('audio.form') }}" class="btn btn-outline-primary mt-3">
            Upload Another
          </a>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
