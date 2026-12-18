
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Bantay Baybay</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #bce9e9, #087f91);
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px #0002;
        }

        .brand {
            text-align: center;
            color: #087f91;
            font-weight: bold;
            margin-bottom: 30px;
        }

        h2 {
            text-align: center;
            color: #12334a;
        }

        p {
            text-align: center;
            color: #718096;
            line-height: 1.6;
            font-size: 14px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 25px 0 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d5e0e8;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #079b9e;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #079b9e;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #067780;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #078c9b;
            text-decoration: none;
            font-size: 14px;
        }

        .message {
            background: #e0f7e9;
            color: #176b3a;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-top: 15px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 8px;
        }
    </style>
</head>

<body>

<div class="card">

    <div class="brand">⌁ BANTAY BAYBAY</div>

    <h2>Forgot Password?</h2>

    <p>
        No worries! Enter your registered email address
        and we will send you a link to reset your password.
    </p>

    @if (session('status'))
        <div class="message">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            placeholder="Enter your registered email"
            value="{{ old('email') }}"
            required
        >

        <button type="submit">
            SEND PASSWORD RESET LINK
        </button>
    </form>

    <a href="{{ route('login') }}" class="back">
        ← Back to Login
    </a>

</div>

</body>
</html>
