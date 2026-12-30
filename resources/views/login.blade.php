@extends('layouts.app')
@section('title', 'PayUp - Login')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/loginpage.css') }}">
@endpush
@section('content')
    <main class="login-wrapper">
        <section class="login-card">
    
            <div class="logo-container">
                <div class="payup-logo">
                    <span class="pay-text">Pay</span><span class="up-badge">Up</span>
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-12 col-md-6">
                    <h1 class="welcome-title">Selamat Datang :)</h1>
                    <p class="welcome-subtitle">
                        Tolong <strong>login</strong> ke akun admin atau karyawan.
                    </p>
                </div>

                <div class="col-12 col-md-6">
                    <form action="/login" method="POST" class="login-form ms-md-auto">
                        @csrf
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-4" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <!-- Username -->
                        <div class="input-underline mb-4">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5Zm0 2c-3.87 0-8 1.94-8 5v1a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-1c0-3.06-4.13-5-8-5Z" />
                            </svg>
                            <input type="text" name="username" value="{{ old('username') }}" placeholder="Username"
                                autocomplete="username" required>
                        </div>

                        <!-- Password -->
                        <div class="input-underline mb-4">
                            <svg class="input-icon" viewBox="0 0 28 20" fill="none" aria-hidden="true">
                                <text x="1" y="13" fill="currentColor" font-size="14" font-weight="800"
                                    font-family="Inter, sans-serif">***</text>
                                <rect x="0" y="15" width="24" height="2.4" rx="1.2" fill="currentColor" />
                            </svg>
                            <input type="password" name="password" placeholder="Password" autocomplete="current-password"
                                required>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-3">
                            <button type="submit" class="btn-login w-100">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
@endsection