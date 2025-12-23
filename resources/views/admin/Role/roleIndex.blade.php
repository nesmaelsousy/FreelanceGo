@extends('admin.dashboard')
@section('content')
    <div class="row container mb-5">
        <div class="col-12">
            <div class="card radius-10 w-100">
                <div class="card-header bg-transparent">
                    <h4 class="mb-0">إضافة دور جديد</h4>
                </div>
                {{-- {{ dd($permission) }} --}}
                <div class="card-body">
                    <div class="row g-3">
                        <form action="{{ route('admin.role.store') }}" class="form_add" id="form_add" method="POST">
                            @csrf
                            <div class="mb-2 form-group">
                                <label class="form-label">اسم الدور</label>
                                <input placeholder="أدخل اسم الدور" name="name" class="form-control" type="text">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="mb-2 form-group">
                                <label class="form-label">اسم المستحق</label>
                                <select class="form-select w-auto" name="guard" id="filterGuard">
                                    {{--  تحديد نوع المستحق  --}}
                                    <option value="selected" selected>حدد المستحق </option>
                                    @foreach ($guards as $key => $value)
                                        <option value="{{ $value }}" {{ old('guard') == $value ? 'selected' : '' }}>
                                            {{ $key }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                            @if (empty($permissions))
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    لا توجد صلاحيات متاحة. قم بإضافة صلاحيات أولاً.
                                </div>
                            @else
                                @foreach ($permissions as $guard => $perms)
                                    <div class="permission-group mb-4" data-guard="{{ $guard }}">
                                        <h6 class="border-bottom pb-2">
                                            <i class="fas fa-shield-alt"></i>
                                            صلاحيات {{ $guard }}
                                        </h6>

                                        @foreach ($perms as $perm)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input permission-checkbox" type="checkbox"
                                                    name="permissions[]" value="{{ $perm->id }}"
                                                    id="perm_{{ $perm->id }}" data-guard="{{ $perm->guard_name }}"
                                                    {{ in_array($perm->id, old('permissions', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="perm_{{ $perm->id }}">
                                                    <strong>{{ $perm->name }}</strong>
                                                    @if ($perm->description)
                                                        <br>
                                                        <small class="text-muted">{{ $perm->description }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            @endif


                            <div class="my-3 d-flex gap-2">
                                <button type="submit" id="create_btn" style="background-color: #7212df"
                                    class="btn text-white col-6">إنشاء دور جديد</button>
                                <button id="clear_btn" class="btn btn-secondary col-6" type="button"><i
                                        class="bi bi-arrow-clockwise"></i> إعادة تعيين</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- إغلاق الـ row الأول -->

    <!-- الجدول خارج الـ row الأول -->
    <div class="container-fluid me-4">
        <div class="card">
            <div class="card-header">
                <h5 class="p-2">الادوار والاذونات </h5>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped  table-bordered table-hover w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th>اسم الدور</th>
                                <th>اسم الصلاحية</th>
                                <th>مستحق الصلاحية</th>
                                <th class="text-center">الاجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permissions as $guards => $perms)
                                @foreach ($perms as $perm)
                                    <tr>
                                        <td class="text-center">{{ $perm->id }}</td>
                                        <td>
                                            @if ($perm->roles->count() > 0)
                                                @foreach ($perm->roles as $role)
                                                    <span
                                                        class="badge bg-primary rounded-pill me-1">{{ $role->name }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">لا توجد أدوار</span>
                                            @endif
                                        </td>
                                        <td>{{ $perm->name }}</td>
                                        <td>
                                            <span class="badge bg-success rounded-pill">{{ $perm->guard_name }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="#" class="btn btn-sm btn-outline-warning">
                                                    <i class="bi bi-pencil-fill me-1"></i> تعديل
                                                </a>
                                                <form action="#" method="POST" style="display: inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash-fill me-1"></i> حذف
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        document.querySelector('#clear_btn').onclick = function(e) {
            e.preventDefault();
            document.querySelectorAll('#form_add input').forEach(input => {
                input.value = '';
            });
            document.querySelectorAll('#form_add select').forEach(select => {
                select.value = 'selected';
            });
            document.querySelectorAll('.form_add input[type="checkbox"], .form_add input[type="radio"]').forEach(el => {
                el.checked = false;
            });
        }
    </script>
@endsection
