@extends('layouts.masterProfile')

@section('profileContent')
<div class="profile-grid row g-4 align-items-start">
    
    <!-- الجهة اليسرى: صورة البروفايل + ملخص المستخدم -->
    <div class="col-12 col-lg-4">
        <div class="profile-sidebar">
            <form method="POST" action="{{ route('profile.updateImage') }}" enctype="multipart/form-data" class="text-center">
                @csrf
                @method('PUT')

                <input type="file" onchange="this.form.submit()" id="imageInput" name="picture" accept="image/*" hidden>

                <label for="imageInput" class="avatar-upload-wrapper" title="Change profile photo">
                    <div class="avatar-circle">
                        <img
                            src="{{ isset(auth()->user()->picture) ? asset('images/' . auth()->user()->picture) : asset('images/user-placeholder.png') }}"
                            alt="{{ auth()->user()->name }}"
                        >
                        <div class="avatar-hover-overlay">
                            <i class="bi bi-camera"></i>
                            <span>Change</span>
                        </div>
                    </div>
                    <span class="avatar-edit-badge">
                        <i class="bi bi-camera-fill"></i>
                    </span>
                </label>

                <div class="mt-3">
                    <h4 class="profile-user-name">{{ auth()->user()->name }}</h4>
                    <p class="profile-user-email">{{ auth()->user()->email }}</p>
                </div>

                <label for="imageInput" class="btn-upload-outline mt-2">
                    <i class="bi bi-upload me-1"></i> Upload new photo
                </label>
                <p class="avatar-hint">JPG, PNG or WEBP. Max 2MB.</p>
            </form>

            @error('picture')
                <div class="field-error justify-content-center mt-2">
                    <i class="bi bi-exclamation-circle"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror
        </div>
    </div>

    <!-- الجهة اليمنى: فورم تعديل المعلومات -->
    <div class="col-12 col-lg-8">
        <div class="profile-form-section">
            <div class="profile-section-header">
                <h3>Personal Information</h3>
                <p>Update your personal details and how others see you on HoussamBook.</p>
            </div>

            @if (session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Full Name -->
                <div class="mb-3">
                    <label for="name" class="form-label profile-label">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', auth()->user()->name) }}"
                        class="form-control custom-input @error('name') is-invalid @enderror"
                        placeholder="Enter your full name"
                    >
                    @error('name')
                        @foreach($errors->get('name') as $message)
                            <div class="field-error">
                                <i class="bi bi-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @endforeach
                    @enderror
                </div>

                <!-- Email & Date of Birth فصف واحد -->
                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <label for="email" class="form-label profile-label">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email) }}"
                            class="form-control custom-input @error('email') is-invalid @enderror"
                            placeholder="you@example.com"
                        >
                        @error('email')
                            @foreach($errors->get('email') as $message)
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @endforeach
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="date" class="form-label profile-label">Date of Birth</label>
                        <input
                            type="date"
                            id="date"
                            name="date"
                            value="{{ old('date', auth()->user()->date ? date('Y-m-d', strtotime(auth()->user()->date)) : '') }}"
                            class="form-control custom-input @error('date') is-invalid @enderror"
                        >
                        @error('date')
                            @foreach($errors->get('date') as $message)
                                <div class="field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @endforeach
                        @enderror
                    </div>
                </div>

                <!-- زر الحفظ -->
                <div class="profile-form-actions">
                    <button type="submit" class="btn btn-profile-save">
                        <i class="bi bi-check2-circle me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection