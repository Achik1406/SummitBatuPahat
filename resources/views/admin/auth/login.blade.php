@extends('layouts.admin')

@section('title', 'Admin Login')

@section('content')
<section class="loginn">
    
    
    <div class="wrapper">
        <div class="container">
            <div class="logo-bar">
                <img src="{{ asset('images/logo/logo.png') }}" alt="Summit Logo">
            </div>
            <h1>Welcome To Summit DashBoard</h1>
            
            <form method="POST" action="">
                @csrf
                <input type="text" name="email" placeholder="Email">
                <input type="password" name="password" placeholder="Password">
                <button type="submit" id="login-button">Login</button>
            </form>

            <div style="margin-top: 15px; text-align: center; position: relative; z-index: 10;">
                <a href="{{ route('admin.register.form') }}">Register</a> |
                <a href="#">Forgot Password?</a>
            </div>
        </div>
        
        <ul class="bg-bubbles">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </div>
</section>
@endsection
