@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          Distance Calculator
        </div>

        <div class="card-body">
          <form method="POST" action="{{ route('distance.calculate') }}">
            @csrf

            <h6>Location 1</h6>
            <div class="mb-2">
              <input type="text" name="lat1" class="form-control"
                     placeholder="Latitude"
                     value="{{ old('lat1') }}">
              @error('lat1') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
              <input type="text" name="lng1" class="form-control"
                     placeholder="Longitude"
                     value="{{ old('lng1') }}">
              @error('lng1') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <h6>Location 2</h6>
            <div class="mb-2">
              <input type="text" name="lat2" class="form-control"
                     placeholder="Latitude"
                     value="{{ old('lat2') }}">
              @error('lat2') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
              <input type="text" name="lng2" class="form-control"
                     placeholder="Longitude"
                     value="{{ old('lng2') }}">
              @error('lng2') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button class="btn btn-success w-100">
              Calculate Distance
            </button>
          </form>

          @isset($distance)
            <div class="alert alert-info mt-3 text-center">
              Distance:
              <strong>{{ $distance }} KM</strong>
            </div>
          @endisset

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
