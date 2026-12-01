@extends('layouts.masterProfile')
@section('profileContent')
<div class="row">
                <div class="col-3">
                    
                    <h3>Profile Image :</h3>
                    <form method='POST' action='{{ route('profile.updateImage') }}' enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <input type="file" onchange="this.form.submit()" id="imageInput" name="picture" accept="image/*" hidden>

                        <label for="imageInput" class="avatar-label position-relative d-inline-block rounded-circle overflow-hidden" style="width: 120px; height: 120px; cursor: pointer;">
                        <img src="{{ isset(auth()->user()->picture) ? asset('images/' . auth()->user()->picture) : asset('images/user-placeholder.png') }}" alt="User Image" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                        <div class="camera-overlay position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex justify-content-center align-items-center text-white">
                            <i class="bi bi-camera"></i>
                        </div>
                        </label>
                    </form>
                    @error('picture')
                        <x-alert type="danger" :message="$message" />
                    @enderror
                </div>
                <div class="col-9">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" value="{{ auth()->user()->name }}" class="form-control mb-3 border border-dark rounded bg-light" >
                        @error('name')
                            @foreach($errors->get('name') as $message)
                                <x-alert type="danger" :message="$message" />
                            @endforeach
                        @enderror
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" class="form-control mb-3 border border-dark rounded bg-light" >
                        @error('email')
                            @foreach($errors->get('email') as $message)
                                <x-alert type="danger" :message="$message" />
                            @endforeach
                        @enderror
                        <label for="date">Date of Birth:</label>
                        <input type="date" id="date" name="date" value="{{ date('Y-m-d', strtotime(auth()->user()->date)) }}" class="form-control mb-3 border border-dark rounded bg-light">
                        @error('date')
                            @foreach($errors->get('date') as $message)
                                <x-alert type="danger" :message="$message" />
                            @endforeach
                        @enderror
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
@endsection