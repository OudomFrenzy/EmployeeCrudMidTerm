@extends('layouts.admin')

@section('content')

<style>
    :root {
        --primary-color: #060715;
        --border-color: #020b17;
        --text-muted: #64748b;
    }

    .saas-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .account-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 2rem;
    }

    /* Left Side: Identity Card */
    .identity-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        text-align: center;
        height: fit-content;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .profile-upload-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 1.5rem;
    }

    /* Updated to match your width="90" and rounded-circle requirements */
    .profile-img-big {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border: 4px solid #f8fafc;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .upload-overlay {
        position: absolute;
        bottom: -5px;
        right: -5px;
        background: var(--primary-color);
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 2px solid white;
        transition: transform 0.2s;
    }

    .upload-overlay:hover {
        transform: scale(1.1);
    }

    /* Right Side: Form Card */
    .form-card {
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.025em;
        margin-bottom: 0.5rem;
    }

    .saas-input {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .saas-input:focus {
        background-color: white;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(6, 7, 21, 0.05);
    }

    .btn-save {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.2s;
    }

    .btn-save:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .account-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="saas-container">
    <div class="mb-4">
        <h2 class="fw-bold">Profile Management</h2>
        <p class="text-muted">Manage your public profile and account security.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="ph-bold ph-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="account-grid">
            
            <!-- Left: Sidebar Identity -->
            <div class="identity-card">
                <div class="profile-upload-wrapper">
                    {{-- Logic requested applied here --}}
                    @if($user->photo)
                        <img id="preview" src="{{ asset('uploads/'.$user->photo) }}" width="90" height="90" class="rounded-circle profile-img-big">
                    @else
                        <img id="preview" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}" width="90" height="90" class="rounded-circle profile-img-big">
                    @endif

                    <label for="photo-input" class="upload-overlay">
                        <i class="ph-bold ph-camera"></i>
                    </label>
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-0">{{ $user->email }}</p>
                <hr class="my-4 opacity-50">
                <p class="text-start small text-muted">Click the camera icon to update your profile picture. PNG or JPG preferred.</p>
            </div>

            <!-- Right: Detailed Fields -->
            <div class="form-card">
                <input type="file" name="photo" id="photo-input" class="d-none" onchange="previewImage(this)">
                
                <div class="mb-4">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control saas-input" placeholder="Your name">
                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control saas-input" placeholder="name@company.com">
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn btn-save w-100">
                        <i class="ph-bold ph-floppy-disk"></i> Save Account Changes
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection