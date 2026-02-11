@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header fw-bold">Edit User</div>

    <div class="card-body">
        <form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
            @csrf

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Name</label>
                    <input type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        class="form-control">
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        class="form-control" required>
                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <label>Mobile</label>
                    <input type="text"
                        name="mobile"
                        value="{{ old('mobile', $user->mobile) }}"
                        class="form-control">
                    @error('mobile')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label>Profile Pic</label>
                    <input type="file" name="image" class="form-control">

                    @error('image')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                    @if($user->profile_pic)
                    <img src="{{ asset('uploads/'.$user->profile_pic) }}"
                        class="mt-2 rounded"
                        width="80">
                    @endif
                </div>
            </div>

            <button class="btn btn-success">Update</button>
            <a href="{{route('users.index')}}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

@endsection