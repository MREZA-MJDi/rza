<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>ورود مدیر | {{ config('studio.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>body{background:#0d0d0d;color:#f4efe6;font-family:'Vazirmatn',sans-serif}</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<form method="POST" action="{{ url('admin/login') }}" class="w-full max-w-sm bg-white/5 border border-white/15 rounded-2xl p-6 space-y-4">
    @csrf
    <h1 class="text-2xl font-black">ورود به پنل {{ config('studio.name') }}</h1>
    @if($errors->any())<div class="bg-orangeBlast text-black font-bold px-3 py-2 rounded-lg text-sm" role="alert">{{ $errors->first() }}</div>@endif
    <label class="block text-xs font-bold text-gray-300">ایمیل<input type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr" class="fld mt-1"></label>
    <label class="block text-xs font-bold text-gray-300">رمز عبور<input type="password" name="password" required dir="ltr" class="fld mt-1"></label>
    <label class="flex items-center gap-2 text-xs text-gray-300"><input type="checkbox" name="remember" value="1"> مرا به خاطر بسپار</label>
    <button class="btn-lime w-full">ورود</button>
</form>
</body>
</html>
