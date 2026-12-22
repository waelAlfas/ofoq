
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'لوحة التحكم | OFOQ')</title>

    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
</head>
<body>

    <div class="admin-wrapper">

        @include('admin.layouts.sidebar')

        <main class="main-content">

            @include('admin.layouts.header')

            <div class="page-content">
                @yield('content')
            </div>

        </main>

    </div>

</body>
</html>
