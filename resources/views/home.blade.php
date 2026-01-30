@extends('layout.app')

@section('title', 'Apex Task - Login')

@section('content')

    <div class="container-fluid" style="margin-top: 58px;">
        <div class="row mt-5 p-5 rounded-5 login-container border">
            <div class="logo-section">
                <div class="logo"></div>
                <h1 class="title">Apex Task</h1>
                <p class="subtitle">Manage your Team and Productivity with ease</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger text-center alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('make-login') }}" method="POST" id="loginForm">
                @csrf
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <span class="loading"></span>
                    <span class="btn-text">Sign In</span>
                </button>
            </form>

            <div class="divider">
                <span>or</span>
            </div>

            <div class="signup-link">
                Don't have an account? <a href="#">Create one now</a>
            </div>
        </div>
    </div>


    <script>
        const form = document.getElementById('loginForm');
        const loginBtn = form.querySelector('.login-btn');
        const loading = loginBtn.querySelector('.loading');
        const btnText = loginBtn.querySelector('.btn-text');

        // Add input animation effects
        const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Add subtle parallax effect to background
        document.addEventListener('mousemove', function(e) {
            const container = document.querySelector('.login-container');
            const xAxis = (window.innerWidth / 2 - e.pageX) / 100;
            const yAxis = (window.innerHeight / 2 - e.pageY) / 100;

            container.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
        });

        document.addEventListener('mouseleave', function() {
            const container = document.querySelector('.login-container');
            container.style.transform = 'rotateY(0deg) rotateX(0deg)';
        });
    </script>

@endsection
