{{-- filepath: resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('header', 'Page Title')

@section('content')
<div class="row">
    {{-- <nav class="col-md-2 sidebar">
        <h4 class="mt-3 mb-4 text-center">القائمة</h4>
        <a href="{{ route('dashboard') }}" class="active">Yemen Fleet</a>
        <a href="{{ route('admin.companies.index') }}">الشركات</a>
        <a href="#">الشاحنات</a>
        <a href="#">الأجهزة</a>
    </nav> --}}
    <main class="col-md-10 p-4">
        <h2 class="mb-4">Yemen Fleet</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- بطاقة عدد الشركات -->
            <div class="bg-gradient-to-r from-purple-500 to-purple-400 rounded-xl shadow-lg p-6 flex items-center gap-4">
                <div class="bg-white rounded-full p-3 shadow">
                    <i class="bi bi-building text-purple-500 text-3xl"></i>
                </div>
                <div>
                    <h5 class="text-white text-lg font-bold mb-1">عدد الشركات</h5>
                    <p class="text-white text-2xl font-semibold">{{ \App\Models\Company::count() }}</p>
                </div>
            </div>
            <!-- بطاقة عدد الأجهزة -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-400 rounded-xl shadow-lg p-6 flex items-center gap-4">
                <div class="bg-white rounded-full p-3 shadow">
                    <i class="bi bi-hdd-network text-blue-500 text-3xl"></i>
                </div>
                <div>
                    <h5 class="text-white text-lg font-bold mb-1">عدد الأجهزة</h5>
                    <p class="text-white text-2xl font-semibold">{{ \App\Models\Device::count() }}</p>
                </div>
            </div>
            <!-- بطاقة عدد الشاحنات -->
            <div class="bg-gradient-to-r from-green-500 to-green-400 rounded-xl shadow-lg p-6 flex items-center gap-4">
                <div class="bg-white rounded-full p-3 shadow">
                    <i class="bi bi-truck text-green-500 text-3xl"></i>
                </div>
                <div>
                    <h5 class="text-white text-lg font-bold mb-1">عدد الشاحنات</h5>
                    <p class="text-white text-2xl font-semibold">{{ \App\Models\Truck::count() }}</p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
