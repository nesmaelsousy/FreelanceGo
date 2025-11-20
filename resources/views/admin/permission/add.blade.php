@extends('admin.dashboard')

@section('content')
<div class="min-vh-100 bg-light py-4">
    <div class="container w-75 p-5 card shadow">
         <div class="header">
            <h5 class="modal-title" id="addPermissionModalLabel">
                <i class="bi bi-plus"></i> إضافة صلاحية 
            </h5>

        </div>
        <form action="{{ route('admin.permission.store') }}" method="POST" id="permissionForm">
            @csrf
            @include('admin.permission.form')
                <button type="submit" class="btn text-white"
                    style="background-color: #7212df; border-radius: 8px; padding: 0.6rem 1.5rem;">
                    <i class="bi bi-save"></i> حفظ الصلاحية
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection
