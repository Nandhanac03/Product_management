@extends('layouts')
@section('title','Product Management')
@section('content')


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Login</title>
    <style>

                   /* alertbox */
.custom-alert {
    position: fixed;
    top: 30px;
    right: 30px;
    padding: 15px 25px;
    border-radius: 10px;
    color: white;
    font-size: 16px;
    font-weight: bold;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    z-index: 9999;
    opacity: 0;
    animation: fadeInOut 4s ease forwards;
}

.success-alert {
    background-color: #4CAF50;
}

.error-alert {
    background-color: #f44336;
}

@keyframes fadeInOut {
    0%   { opacity: 0; transform: translateY(-20px); }
    10%  { opacity: 1; transform: translateY(0); }
    90%  { opacity: 1; transform: translateY(0); }
    100% { opacity: 0; transform: translateY(-20px); }
}

        .alertify .ajs-header {
    background: #e91e63;
    color: white;
    font-weight: bold;
}

.alertify .ajs-ok {
    background: #d32f2f !important;
    color: white !important;
    padding: 5px 15px;
    border-radius: 6px;
}

.alertify .ajs-cancel {
    background: #777 !important;
    color: white !important;
    padding: 5px 15px;
    border-radius: 6px;
}

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"]
         {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Ensures padding doesn't increase total width */
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }

            .custom-alert {
        background-color: #d4edda;
        color: #155724;
        padding: 10px;
        border: 1px solid #c3e6cb;
        border-radius: 5px;
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
       <!-- resources/views/auth/login.blade.php -->
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
        @error('email')
            <span>{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>
        @error('password')
            <span>{{ $message }}</span>
        @enderror
    </div>
<br>
    <button type="submit">Login</button>
</form>
    </div>
</body>
</html>
@if(session('success'))
    <div class="custom-alert success-alert" id="alertBox">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="custom-alert error-alert" id="alertBox">
        {{ session('error') }}
    </div>
@endif


@endsection