@extends('layouts.main')
@section('title', 'Account Settings')

@section('content')
<nav aria-label="breadcrumb" class="small">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Account settings</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="surface p-4 p-lg-5">
            <h1 class="h3 mb-1">Account settings</h1>
            <p class="text-muted-souq mb-4">Update the contact details buyers see on your ads.</p>

            @if (session('status'))
                <div class="alert alert-success"><i class="fas fa-check-circle me-1"></i> {{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('account.update') }}" method="post">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" maxlength="255" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control" id="email" value="{{ $user->email }}" disabled>
                </div>

                <div class="mb-4">
                    <label for="phone" class="form-label fw-semibold">Phone number <span class="text-muted-souq fw-normal">(optional)</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" maxlength="20" placeholder="012-345 6789" autocomplete="tel" value="{{ old('phone', $user->phone) }}">
                    </div>
                    <div class="form-text"><i class="fas fa-lock me-1"></i>Only shown to signed-in users on your ads and profile, with Call and WhatsApp buttons.</div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="far fa-save me-1"></i> Save changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
