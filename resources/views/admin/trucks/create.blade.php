{{-- filepath: c:\Users\Ahmed_ALsharabi\Yemen.Fleet_Pro\resources\views\admin\companies\create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center">إضافة شركة جديدة</h2>
    @if(session('success'))
        <div class="d-flex justify-content-center align-items-center" style="height: 60vh;">
            <div class="text-center">
                <svg width="80" height="80" fill="green" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM7 10.414l4.293-4.293-1.414-1.414L7 7.586 6.121 6.707 4.707 8.121 7 10.414z"/>
                </svg>
                <h4 class="mt-3 text-success">تم إضافة الشركة بنجاح</h4>
            </div>
        </div>
        <script>
            setTimeout(function() {
                window.location.href = "{{ route('admin.companies.index') }}";
            }, 3000);
        </script>
    @else
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('admin.companies.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">اسم الشركة</label>
                            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}">
                        </div>
                        <div class="mb-3">
                            <label for="commercial_number" class="form-label">رقم السجل التجاري</label>
                            <input type="text" name="commercial_number" id="commercial_number" class="form-control" required value="{{ old('commercial_number') }}">
                        </div>
                        <div class="mb-3">
                            <label for="tax_number" class="form-label">الرقم الضريبي</label>
                            <input type="text" name="tax_number" id="tax_number" class="form-control" required value="{{ old('tax_number') }}">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">الهاتف</label>
                            <input type="text" name="phone" id="phone" class="form-control" required value="{{ old('phone') }}">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">العنوان</label>
                            <textarea name="address" id="address" class="form-control" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">الحالة</label>
                            <select name="status" id="status" class="form-select">
                                <option value="active" selected>نشطة</option>
                                <option value="suspended">معلقة</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success">حفظ الشركة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
