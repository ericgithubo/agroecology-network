<header class="bg-white shadow-sm border-b border-gray-200">

    <div class="flex items-center justify-between px-8 py-5">

        <div>

            <h2 class="text-2xl font-bold text-gray-800">
                @yield('page-title')
            </h2>

            <p class="text-sm text-gray-500">
                Welcome to the Agroecology Network Content Management System
            </p>

        </div>

        <div class="flex items-center gap-5">

            <button class="text-2xl hover:text-green-700">
                🔔
            </button>

            <div class="text-right">

                <h4 class="font-semibold text-gray-800">
                    {{ auth()->user()->name }}
                </h4>

                <p class="text-sm text-gray-500">
                    Administrator
                </p>

            </div>

        </div>

    </div>

</header>