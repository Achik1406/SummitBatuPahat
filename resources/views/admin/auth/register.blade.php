@extends('layouts.admin')

@section('title', 'Admin Register')

@section('content')
<section class="registerr">
    
    
    <div class="wrapper">
        <div class="container">
            <div class="logo-bar">
                <img src="{{ asset('images/logo/logo.png') }}" alt="Summit Logo">
            </div>
            <h1>Register New User</h1>
            
            @if ($errors->any())
                <div style="color: red; margin-bottom: 10px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div style="color: green; margin-bottom: 10px;">
                    {{ session('success') }}
                </div>
            @endif

            <form class="form" action="{{ route('admin.register') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Name" value="{{ old('name') }}">
                <input type="text" name="email" placeholder="Email" value="{{ old('email') }}">
                <input type="password" name="password" placeholder="Password">
                <input type="password" name="password_confirmation" placeholder="Confirm Password">
                <button type="submit" id="login-button">Register</button>
            </form>

            <div style="margin-top: 15px; text-align: center;">
            <a href="">Login</a> 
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
