@extends('admin.master')

@section('title', 'لوحة تحكم | إدارة الأدوار')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card radius-10 w-100">
            <div class="card-header bg-transparent">
                <h5 class="mb-0">@lang('إنشاء دور جديد')</h5>
            </div>
            <div class="card-body">
                <!-- ⭐ الرسائل -->
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
                @endif
                
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <!-- ⭐ الفورم -->
                <form action="{{ route('admin.role.store') }}" method="POST" id="roleForm">
                    @csrf
                    
                    <!-- اسم الدور -->
                    <div class="mb-3">
                        <label class="form-label">@lang('اسم الدور') *</label>
                        <input type="text" name="name" class="form-control" 
                               value="{{ old('name') }}" required
                               placeholder="مثال: مدير-المحتوى">
                        <small class="text-muted">اسم فريد يمثل الدور</small>
                    </div>
                    
                    <!-- وصف الدور -->
                    <div class="mb-3">
                        <label class="form-label">@lang('وصف الدور')</label>
                        <textarea name="description" class="form-control" 
                                 placeholder="وصف مختصر للدور">{{ old('description') }}</textarea>
                    </div>
                    
                    <!-- Guard -->
                    <div class="mb-3">
                        <label class="form-label">@lang('نوع النظام') *</label>
                        <select name="guard" class="form-control" required id="guardSelect">
                            <option value="" disabled selected>اختر نوع النظام</option>
                            @foreach($guards as $key => $value)
                                <option value="{{ $value }}" 
                                    {{ old('guard') == $value ? 'selected' : '' }}>
                                    {{ $key }} ({{ $value }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">حدد من أين سيدخل أصحاب هذا الدور</small>
                    </div>
                    
                    <!-- الصلاحيات -->
                    <div class="mb-3">
                        <label class="form-label">@lang('الصلاحيات') *</label>
                        
                        <!-- تحذير إذا لا توجد صلاحيات -->
                        @if(empty($permissions))
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            لا توجد صلاحيات متاحة. قم بإضافة صلاحيات أولاً.
                        </div>
                        @else
                        
                        <!-- فلترة الصلاحيات حسب الـ Guard -->
                        @foreach($permissions as $guard => $perms)
                            <div class="permission-group mb-4" data-guard="{{ $guard }}">
                                <h6 class="border-bottom pb-2">
                                    <i class="fas fa-shield-alt"></i>
                                    صلاحيات {{ $guard }}
                                </h6>
                                
                                @foreach($perms as $perm)
                                <div class="form-check mb-2">
                                    <input class="form-check-input permission-checkbox" 
                                           type="checkbox" 
                                           name="permissions[]" 
                                           value="{{ $perm->id }}"
                                           id="perm_{{ $perm->id }}"
                                           data-guard="{{ $perm->guard_name }}"
                                           {{ in_array($perm->id, old('permissions', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $perm->id }}">
                                        <strong>{{ $perm->name }}</strong>
                                        @if($perm->description)
                                        <br>
                                        <small class="text-muted">{{ $perm->description }}</small>
                                        @endif
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        @endforeach
                        
                        <!-- عدادات -->
                        <div class="alert alert-info mt-3">
                            <div class="d-flex justify-content-between">
                                <span>
                                    <i class="fas fa-check-circle"></i>
                                    الصلاحيات المختارة: 
                                    <span id="selectedCount">0</span>
                                </span>
                                <button type="button" class="btn btn-sm btn-outline-secondary" 
                                        onclick="$('.permission-checkbox').prop('checked', false); updateCounter();">
                                    <i class="fas fa-times"></i> إلغاء الكل
                                </button>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <!-- الأزرار -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> @lang('حفظ الدور')
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> @lang('إعادة تعيين')
                        </button>
                        <a href="{{ route('admin.role.index') }}" class="btn btn-outline-dark">
                            <i class="fas fa-arrow-right"></i> @lang('العودة للقائمة')
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ⭐ جدول عرض الأدوار -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card radius-10">
            <div class="card-header bg-transparent">
                <h5 class="mb-0">@lang('قائمة الأدوار')</h5>
            </div>
            <div class="card-body">
                @if(isset($roles) && $roles->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>@lang('اسم الدور')</th>
                                <th>@lang('نوع النظام')</th>
                                <th>@lang('عدد الصلاحيات')</th>
                                <th>@lang('تاريخ الإنشاء')</th>
                                <th>@lang('العمليات')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $index => $role)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $role->name }}</strong>
                                    @if($role->description)
                                    <br><small class="text-muted">{{ $role->description }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $role->guard_name == 'admin' ? 'primary' : 'success' }}">
                                        {{ $role->guard_name }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $role->permissions->count() }} صلاحية
                                    </span>
                                </td>
                                <td>{{ $role->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-info" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#viewModal{{ $role->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ route('admin.role.edit', $role->id) }}" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.role.destroy', $role->id) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <!-- Modal لعرض التفاصيل -->
                                    <div class="modal fade" id="viewModal{{ $role->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">تفاصيل الدور: {{ $role->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h6>الصلاحيات:</h6>
                                                    <ul>
                                                        @foreach($role->permissions as $permission)
                                                        <li>{{ $permission->name }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    @if($roles instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="d-flex justify-content-center mt-3">
                        {{ $roles->links() }}
                    </div>
                    @endif
                    
                </div>
                @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <h5>لا توجد أدوار مضافة بعد</h5>
                    <p>قم بإنشاء أول دور باستخدام النموذج أعلاه</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // فلترة الصلاحيات حسب الـ Guard
    function filterPermissions() {
        const selectedGuard = $('#guardSelect').val();
        
        $('.permission-group').each(function() {
            const groupGuard = $(this).data('guard');
            
            if (groupGuard === selectedGuard) {
                $(this).show();
                $(this).find('.permission-checkbox').prop('disabled', false);
            } else {
                $(this).hide();
                $(this).find('.permission-checkbox').prop('disabled', true).prop('checked', false);
            }
        });
        
        updateCounter();
    }
    
    // تحديث عداد الصلاحيات المختارة
    function updateCounter() {
        const selectedCount = $('.permission-checkbox:checked').length;
        $('#selectedCount').text(selectedCount);
        
        // تحذير إذا لم يتم اختيار أي صلاحية
        if (selectedCount === 0) {
            $('#selectedCount').parent().addClass('text-danger');
        } else {
            $('#selectedCount').parent().removeClass('text-danger');
        }
    }
    
    // الأحداث
    $('#guardSelect').on('change', filterPermissions);
    $('.permission-checkbox').on('change', updateCounter);
    
    // فلترة أولية عند التحميل
    if ($('#guardSelect').val()) {
        filterPermissions();
    }
    
    // تأكيد قبل الإرسال
    $('#roleForm').on('submit', function(e) {
        const selectedCount = $('.permission-checkbox:checked').length;
        
        if (selectedCount === 0) {
            e.preventDefault();
            alert('⚠️ يجب اختيار صلاحية واحدة على الأقل');
            return false;
        }
        
        // تحقق من توافق الصلاحيات مع الـ Guard
        const selectedGuard = $('#guardSelect').val();
        let hasIncompatible = false;
        
        $('.permission-checkbox:checked').each(function() {
            if ($(this).data('guard') !== selectedGuard) {
                hasIncompatible = true;
            }
        });
        
        if (hasIncompatible) {
            e.preventDefault();
            alert('❌ هناك صلاحيات غير متوافقة مع نوع النظام المختار');
            return false;
        }
        
        return true;
    });
    
    // تحديث العداد أول مرة
    updateCounter();
});
</script>

<style>
.permission-group {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    background-color: #f8f9fa;
}

.permission-group h6 {
    color: #7212df;
    font-weight: bold;
}

.form-check-label {
    cursor: pointer;
    user-select: none;
}

.form-check-input:checked ~ .form-check-label {
    font-weight: bold;
    color: #7212df;
}

#selectedCount {
    font-weight: bold;
    font-size: 1.2em;
}
</style>
@endsection