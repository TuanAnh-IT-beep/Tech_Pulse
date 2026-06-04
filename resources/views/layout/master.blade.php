<!DOCTYPE html>
<html lang="en" style="width: 100%; height: 100%;">

<head>
    @include('layout.head')
    <title>@yield('title')</title>
    <title>@yield('title', 'Trang chủ - Hệ thống quản lý')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body style="width: 100%; height: 100%;background-color: #FFAEAD;">
    @include('layout.header')
    <main class="w-100 h-100">
        <div class="row w-100 h-100">
            @include('layout.navbar')
            <div class="col-10 p-4">
                @yield('main_content')
            </div>
        </div>
    </main>
</body>

</html>
