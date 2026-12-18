
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Bantay Baybay</title>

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
            padding: 20px;
            background: linear-gradient(135deg, #bce9e9, #087f91);
        }

        .card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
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

        label {
            display: block;
            font-weight: bold;
            margin: 20px 0 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5e0e8;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #079b9e;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="card">

    <div class="brand">⌁ BANTAY BAYBAY</div>

    <h2>Reset Your Password</h2>

    <p>Enter your new password below.</p>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $email) }}"
            required
        >

        <label>New Password</label>
        <input
            type="password"
            name="password"
            placeholder="Enter new password"
            required
        >

        <label>Confirm New Password</label>
        <input
            type="password"
            name="password_confirmation"
            placeholder="Confirm new password"
            required
        >

        <button type="submit">
            RESET PASSWORD
        </button>

    </form>

</div>

</body>
</html>
