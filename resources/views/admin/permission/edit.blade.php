 @extends('admin.dashboard')
@section('content')
<div class="min-vh-100 bg-light py-4">
    <div class="container w-75 p-5 card shadow">
         <div class="header">
            <h5 class="modal-title" id="addPermissionModalLabel">
                <i class="bi bi-pencil-square"></i> التعديل على الصلاحية   
            </h5>

        </div>
        <form action="{{ route('admin.permission.update',$permission->id) }}" method="POST" id="permissionForm">
            @csrf
            @method('PUT')
            @include('admin.permission.form')
                <button type="submit" class="btn text-white"
                    style="background-color: #7212df; border-radius: 8px; padding: 0.6rem 1.5rem;">
                    <i class="bi bi-save"></i> حفظ التغيرات
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection