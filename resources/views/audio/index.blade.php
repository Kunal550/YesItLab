@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          Audio Duration Checker
        </div>

        <div class="card-body">
          <form method="POST" action="{{ route('audio.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
              <label class="form-label">Upload Audio File</label>
              <input type="file" name="audio" class="form-control">
              @error('audio')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <button class="btn btn-success w-100">
              Get Play Time
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
