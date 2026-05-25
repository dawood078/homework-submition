@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrapper">
    <div class="auth-illustration">
        <div class="auth-branding">
            <h1>Homework Submission <br>& Grading System</h1>
            <p>Empowering educators and students with a seamless digital workflow for assignments, grading, and feedback.</p>
        </div>
        <img src="{{ asset('images/login-illustration.png') }}" alt="Digital Homework Illustration" class="illustration-img">
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <!-- Decorative Icon -->
            <div style="width: 64px; height: 64px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1)); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem auto; border: 1px solid rgba(99, 102, 241, 0.2);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                    <path d="M2 17l10 5 10-5"></path>
                    <path d="M2 12l10 5 10-5"></path>
                </svg>
            </div>
            
            <h1 style="background: linear-gradient(135deg, var(--text-color), var(--primary-color)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Welcome Back</h1>
            <p style="text-align: center; color: var(--text-muted); margin-top: -1rem; margin-bottom: 2.5rem; font-weight: 500;">Please sign in to your account</p>
            
            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.875rem; font-size: 1rem; margin-top: 1rem;">Sign In</button>
            </form>
        </div>
    </div>
</div>
@endsection
