<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login | Bantay Baybay</title>
<style>
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:Inter,Arial,sans-serif;color:#0b2f4d;background:linear-gradient(#b3e3f4,#7fcbe6 55%,#57b6d6);position:relative;overflow:hidden}
    .cloud{position:absolute;background:rgba(255,255,255,.55);border-radius:50%;filter:blur(2px)}
    .waves{position:absolute;bottom:0;left:0;width:100%;height:260px}
    .card{position:relative;z-index:2;width:430px;max-width:92vw;background:#fff;border-radius:18px;padding:34px 36px 38px;text-align:center;box-shadow:0 18px 50px rgba(11,47,77,.22)}
    .brand{font-size:28px;font-weight:800;letter-spacing:1px;margin-top:6px}
    .sub{font-size:14px;color:#4b6a85;margin-bottom:12px}
    h2{margin:6px 0 18px;font-size:30px}
    .field{text-align:left;margin-bottom:16px;position:relative}
    .field label{display:block;font-weight:700;font-size:14px;margin-bottom:6px}
    .field input[type=text],.field input[type=password]{width:100%;height:50px;border:1px solid #dbe6ec;border-radius:10px;padding:0 44px 0 14px;font-size:15px;color:#0b2f4d}
    .field input:focus{outline:0;border:2px solid #0e8b99}
    .field.icon input{padding-left:44px}
    .field .l{position:absolute;left:14px;top:41px;color:#6b8196}
    .field .eye{position:absolute;right:14px;top:39px;cursor:pointer;color:#6b8196;user-select:none}
    .check{display:flex;align-items:center;gap:8px;font-size:14px;margin:4px 0 16px}
    .check input{width:18px;height:18px;accent-color:#0e8b99}
    .btn{width:100%;height:50px;border:0;border-radius:10px;background:#0e8b99;color:#fff;font-weight:700;font-size:16px;cursor:pointer;box-shadow:0 8px 16px rgba(14,139,153,.3)}
    .btn:hover{background:#0b7a87}
    .or{display:flex;align-items:center;gap:12px;color:#6b8196;font-size:14px;margin:18px 0}
    .or:before,.or:after{content:"";flex:1;height:1px;background:#dbe6ec}
    .back{color:#0e8b99;font-weight:700;font-size:14px;text-decoration:none}
    .err{color:#e5484d;font-size:13px;margin:-6px 0 12px;text-align:left}
</style>
</head>
<body>

<div class="cloud" style="left:8%;top:70px;width:260px;height:40px"></div>
<div class="cloud" style="right:12%;top:130px;width:300px;height:44px"></div>

<div class="card">
    <svg width="64" height="64" viewBox="0 0 32 32"><path d="M16 2 4 6v9c0 7 5 12 12 15 7-3 12-8 12-15V6z" fill="#117a8b"/><path d="M9 16c3-3 5 3 7 0s4 3 7 0" stroke="#fff" stroke-width="2" fill="none"/></svg>
    <div class="brand">BANTAY BAYBAY</div>
    <div class="sub">Coastal Reporting System</div>

    <h2>Admin Login</h2>

    @if (session('success'))
        <div style="background:#e8f6ef;color:#0f766e;padding:14px;border-radius:8px;font-size:13px;margin-bottom:18px;">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div class="field">
            <label>Email / Username</label>
            <input type="text" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="field icon">
            <label>Password</label>
            <span class="l">🔒</span>
            <input type="password" name="password" id="pw" required>
            <span class="eye" onclick="pw.type = pw.type === 'password' ? 'text' : 'password'">👁</span>
        </div>

        @error('email')<p class="err">{{ $message }}</p>@enderror

        <label class="check"><input type="checkbox" name="remember" checked> Remember me</label>

        <button class="btn" type="submit">LOGIN</button>
    </form>

    <div class="or">OR</div>
    <a class="back" href="{{ route('login') }}">Back to User Login</a>
</div>

<svg class="waves" viewBox="0 0 1440 260" preserveAspectRatio="none">
    <path fill="#8fcfc8" d="M0 110l200-50 220 40 240-60 260 70 280-50 240 40v170H0z"/>
    <path fill="#5fb4d3" d="M0 150h1440v110H0z"/>
    <path fill="#bfe8ee" d="M0 190C300 150 560 220 860 185s400-30 580-5v80H0z"/>
    <path fill="#0e8b99" d="M0 220C320 190 580 250 880 220s400-20 560 0v40H0z"/>
</svg>

<script>
    // Browser Back button on Admin Login -> go to Admin Landing Page
    history.pushState(null, '', location.href);
    window.addEventListener('popstate', function () {
        window.location.href = "{{ route('admin.landing') }}";
    });
</script>

</body>
</html>