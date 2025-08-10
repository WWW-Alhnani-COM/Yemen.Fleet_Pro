{{-- filepath: c:\Users\Ahmed_ALsharabi\Yemen.Fleet_Pro\resources\views\admin\companies\index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center">قائمة الشاحنات</h2>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.trucks.create') }}" class="btn btn-primary">إضافة شركة جديدة</a>
    </div>
    <div class="row mb-3">
        <div class="col-md-6 mx-auto">
            <form method="GET" action="{{ route('admin.trucks.index') }}">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="ابحث عن شاحنة..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i> بحث
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle bg-white shadow-sm">
            <thead class="table-primary">
                <tr class="text-center">
                    <th>#</th>
                    <th>اسم الشركة</th>
                    <th>رقم السجل التجاري</th>
                    <th>الرقم الضريبي</th>
                    <th>الهاتف</th>
                    <th>البريد الإلكتروني</th>
                    <th>العنوان</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                
                @forelse($trucks as $truck)
                <tr class="text-center">
                    <td>{{ $company->id }}</td>
                    <td>{{ $company->name }}</td>
                    <td>{{ $company->commercial_number }}</td>
                    <td>{{ $company->tax_number }}</td>
                    <td>{{ $company->phone }}</td>
                    <td>{{ $company->email }}</td>
                    <td>{{ $company->address }}</td>
                    <td>
                        <span class="badge {{ $company->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ $company->status == 'active' ? 'نشطة' : 'معلقة' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.companies.edit', $company->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                        <form action="{{ route('admin.companies.destroy', $company->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد من حذف الشركة؟');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">لا توجد شركات</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center">
        {{ $companies->links() }}
    </div>
</div>

{{-- Bootstrap Icons CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
