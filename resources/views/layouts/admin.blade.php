<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agroecology Network CMS')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#166534',
                        sidebar: '#0f172a',
                        accent: '#22c55e'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    @include('components.admin.sidebar')

    <div class="flex-1">

        @include('components.admin.navbar')

        <main class="p-8">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>