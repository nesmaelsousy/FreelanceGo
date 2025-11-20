@extends('admin.dashboard')
@section('content')
    <div class="row container mb-5">
        <div class="col-12 gap-3 m-3 p-4 bg-light rounded shadow-sm content-filter d-none">
            <form action="">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <x-form.input name="SearchByName" onkeyup="SearchBy(event)" label="الاسم الصلاحية **"
                            placeholder="الاسم الصلاحية " />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="SearchByDesc" onkeyup="SearchBy(event)" label=" وصف الصلاحية **"
                            placeholder="الوصف  " />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="SearchByGuard" onkeyup="SearchBy(event)" label=" اسم المستحق **  "
                            placeholder="المستحق  " />
                    </div>
                    <div class="col-md-6">
                        <x-form.input name="SearchByMode" onkeyup="SearchBy(event)" label=" اسم المحموعة  **  "
                            placeholder="المجموعة  " />
                    </div>
                    <!-- زر البحث -->
                    <div class="col-12">
                        <div class="text-white btn btn-secondary search p-2 rounded border-0 d-flex justify-content-center align-items-center"
                            style="width: fit-content;">
                            <i class="bi bi-search me-2"></i>
                            <h6 class="mb-0">بحث</h6>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="d-flex w-100 justify-content-center align-items-center p-3 pt-1 pb-1 rounded"
            style="background-color: #7212df;">
            <button
                class="d-flex border-0 bg-transparent w-50 filter justify-content-end align-items-center search text-white border-end px-3 py-1">
                <i class="bi bi-search me-2"></i>
                <h6 class="mb-0">تصفية</h6>
            </button>
            <button
                class="d-flex border-0 bg-transparent w-50 justify-content-start align-items-center return text-white px-3 py-1">
                <i class="bi bi-arrow-clockwise me-2"></i>
                <h6 class="mb-0">اعادة تهيئة</h6>
            </button>
        </div>
    </div>

    <div class="row container">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-transparent">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">إدارة الصلاحيات ({{ $permissions->total() }})</h5>
                        <a href="{{ route('admin.permission.create') }}" type="button" class="btn text-white btn-sm" style="background-color: #7212df;">
                            <i class="bi bi-plus-circle"></i> إضافة صلاحية جديدة
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="d-flex gap-2">
                                <select class="form-select w-auto" id="filterGroup">
                                    <option value="">جميع المجموعات</option>
                                    @foreach ($models as $key => $value)
                                        <option value="{{ $value }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                                <select class="form-select w-auto" id="filterGuard">
                                    <option value="">جميع المستخدمين</option>
                                    @foreach ($guards as $key => $value)
                                        <option value="{{ $value }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row m-1">
                        <div class="table-responsive">
                            <table  class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>اسم الصلاحية</th>
                                        <th>وصف الصلاحية </th>
                                        <th>اسم المستحق</th>
                                        <th> المجموعة </th>
                                        <th>الاجراءات </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($permissions as $permission)
                                          <tr>
                                        <td>{{ $permission->id }}</td>
                                        <td>{{ $permission->name }}</td>
                                        <td>{{ $permission->description }}</td>
                                        <td>{{ $permission->guard_name }}</td>
                                        <td>--</td>
                                        <td>
                                              <a href="{{ route('admin.permission.edit',$permission->id) }}" class="text-warning me-2" 
                                                ><i class="bi bi-pencil-fill"></i></a>
                                                <form action="{{ route('admin.permission.destroy', $permission->id) }}" method="POST" style="display: inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger border-0 "><i class="bi bi-trash-fill"></i></button>
                                                </form>
                                        </td>
                                    </tr>
                                    @empty
                                       <tr> لا بوجد بيانات </tr> 
                                    @endforelse
                                  
                                </tbody>

                            
                            </table>
                            {{ $permissions->links('vendor.pagination.bootstrap-5') }}

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let content = document.querySelector('.content-filter')
            document.querySelector('.filter').onclick = function(e) {
                content.classList.toggle('d-none');
            }
            document.querySelector('.return').onclick = function() {
                document.querySelectorAll('.content-filter input').forEach(input => {
                    input.value = '';
                });
            }
        })
    </script>
@endsection
