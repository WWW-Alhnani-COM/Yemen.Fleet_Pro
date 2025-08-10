{{-- filepath: c:\Users\Ahmed_ALsharabi\Yemen.Fleet_Pro\resources\views\layouts\app.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Yemen Fleet</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex flex-row-reverse">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-md border-l-4 border-blue-500">
            <div class="p-6">
                <!-- User Info -->
                <div class="mb-8 text-center">
                    <h1 class="text-2xl font-bold text-gray-800">Yemen Fleet</h1>
                    <p class="text-gray-600">Alhnani@info.com</p>
                </div>

                <!-- Dashboard Menu -->
                <div class="bg-blue-50 rounded-xl shadow-sm p-4 mb-6 border border-blue-200 flex flex-col items-center">
                    <h2 class="text-lg font-semibold text-blue-700 mb-4 flex items-center gap-2 justify-center">
                        <i class="bi bi-speedometer2 text-blue-500 text-xl"></i>
                        لوحة التحكم
                    </h2>

                    <!-- إدارة الحسابات -->
                    <div class="mb-4 w-full" x-data="{ open: false }">
                        <h3 @click="open = !open" class="text-md font-medium text-gray-600 mb-2 flex items-center gap-2 cursor-pointer select-none justify-center">
                            <i class="bi bi-person-badge text-blue-400"></i>
                            إدارة الحسابات
                            <i :class="open ? 'bi bi-chevron-up' : 'bi bi-chevron-down'" class="ml-2 text-blue-400"></i>
                        </h3>
                        <ul class="space-y-1" x-show="open" x-transition>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-building w-5 h-5 mr-2 text-blue-500"></i>
                                الشركات
                            </li>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-people w-5 h-5 mr-2 text-blue-500"></i>
                                الأفراد
                            </li>
                        </ul>
                    </div>

                    <!-- إدارة الشاحنات -->
                    <div class="mb-4 w-full" x-data="{ open: false }">
                        <h3 @click="open = !open" class="text-md font-medium text-gray-600 mb-2 flex items-center gap-2 cursor-pointer select-none justify-center">
                            <i class="bi bi-truck text-blue-400"></i>
                            إدارة الشاحنات
                            <i :class="open ? 'bi bi-chevron-up' : 'bi bi-chevron-down'" class="ml-2 text-blue-400"></i>
                        </h3>
                        <ul class="space-y-1" x-show="open" x-transition>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-truck w-5 h-5 mr-2 text-blue-500"></i>
                                الشاحنات
                            </li>
                        </ul>
                    </div>

                    <!-- إدارة الأجهزة -->
                    <div class="mb-4 w-full" x-data="{ open: false }">
                        <h3 @click="open = !open" class="text-md font-medium text-gray-600 mb-2 flex items-center gap-2 cursor-pointer select-none justify-center">
                            <i class="bi bi-hdd-network text-blue-400"></i>
                            إدارة الأجهزة
                            <i :class="open ? 'bi bi-chevron-up' : 'bi bi-chevron-down'" class="ml-2 text-blue-400"></i>
                        </h3>
                        <ul class="space-y-1" x-show="open" x-transition>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-geo-alt w-5 h-5 mr-2 text-blue-500"></i>
                                أجهزة التتبع GPS
                            </li>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-fuel-pump w-5 h-5 mr-2 text-blue-500"></i>
                                أجهزة تتبع الوقود
                            </li>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-tools w-5 h-5 mr-2 text-blue-500"></i>
                                أجهزة فحص الشاحنات
                            </li>
                        </ul>
                    </div>

                    <!-- التقارير -->
                    <div class="mb-4 w-full" x-data="{ open: false }">
                        <h3 @click="open = !open" class="text-md font-medium text-gray-600 mb-2 flex items-center gap-2 cursor-pointer select-none justify-center">
                            <i class="bi bi-file-earmark-text text-blue-400"></i>
                            التقارير
                            <i :class="open ? 'bi bi-chevron-up' : 'bi bi-chevron-down'" class="ml-2 text-blue-400"></i>
                        </h3>
                        <ul class="space-y-1" x-show="open" x-transition>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-file-earmark-truck w-5 h-5 mr-2 text-blue-500"></i>
                                تقارير الشاحنات
                            </li>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-file-earmark-cpu w-5 h-5 mr-2 text-blue-500"></i>
                                تقارير الأجهزة
                            </li>
                        </ul>
                    </div>

                    <!-- الإعدادات -->
                    <div class="mb-4 w-full" x-data="{ open: false }">
                        <h3 @click="open = !open" class="text-md font-medium text-gray-600 mb-2 flex items-center gap-2 cursor-pointer select-none justify-center">
                            <i class="bi bi-gear-fill text-blue-400"></i>
                            الإعدادات
                            <i :class="open ? 'bi bi-chevron-up' : 'bi bi-chevron-down'" class="ml-2 text-blue-400"></i>
                        </h3>
                        <ul class="space-y-1" x-show="open" x-transition>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-sliders w-5 h-5 mr-2 text-blue-500"></i>
                                إعدادات النظام
                            </li>
                            <li class="flex items-center justify-center text-gray-600 hover:text-blue-600 transition cursor-pointer px-2 py-1 rounded hover:bg-blue-100">
                                <i class="bi bi-person-gear w-5 h-5 mr-2 text-blue-500"></i>
                                إعدادات المستخدم
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="flex justify-between mt-8">
                    {{-- <a href="#" class="btn btn-primary bg-blue-500 text-white px-4 py-2 rounded">تسجيل الدخول</a>
                    <a href="#" class="btn btn-danger bg-red-500 text-white px-4 py-2 rounded">تسجيل الخروج</a> --}}
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header ?? '' }}
                </div>
            </header>

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
