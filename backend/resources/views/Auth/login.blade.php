<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول | أفق</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f8fafc;
            color: #0f172a;
            font-family: "IBM Plex Sans Arabic", "Tajawal", system-ui, sans-serif;
            padding: 1.25rem;
        }
        .card {
            width: min(410px, 100%);
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 2rem;
            display: grid;
            gap: 1rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }
        .brand { color: #ea580c; font-weight: 800; font-size: 0.9rem; }
        h1 { margin: 0; font-size: 1.35rem; font-weight: 800; }
        .field { display: grid; gap: 0.35rem; }
        label { color: #475569; font-size: 0.9rem; font-weight: 600; }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 0.72rem 0.9rem;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            font-family: inherit;
        }
        input:focus { outline: none; border-color: #ea580c; background: #fff; }
        button {
            padding: 0.78rem;
            border: 0;
            border-radius: 10px;
            background: #ea580c;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.95rem;
        }
        button:hover { background: #c2410c; }
        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 0.65rem 0.85rem;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <form class="card" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="brand">منصة أفق • OFOQ</div>
        <h1>دخول لوحة التحكم</h1>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <div class="field">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="field">
            <label for="password">كلمة المرور</label>
            <input id="password" type="password" name="password" required>
        </div>

        <label style="display: flex; gap: 0.45rem; align-items: center; cursor: pointer;">
            <input type="checkbox" name="remember" value="1"> تذكرني
        </label>

        <button type="submit">دخول</button>
    </form>
</body>
</html>
