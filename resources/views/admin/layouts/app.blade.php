<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PremedCare Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="{{ asset('js/admin.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        tl: '#03A89C',
                        bl: '#1D3664',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 font-sans flex">
    <!-- Sidebar -->
    <div class="w-[15rem] bg-bl text-white">
        @include('admin.partials.sidebar')
    </div>

    <!-- Main Content Area -->
    <div class="flex-1">
        <!-- Header/Navbar -->
        @include('admin.partials.navbar')

        <!-- Main Content -->
        <main class="p-2 overflow-x-auto">
            @yield('content')
        </main>
    </div>
</body>

</html>