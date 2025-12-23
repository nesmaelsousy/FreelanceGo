@extends('master')
@section('content')
    {{-- add project  --}}
    <div class="modal fade" id="addProject" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" style="color: " id="exampleModalLabel">اضافة مشروع جديد </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form_add" action="{{ route('projects.store') }}" id="form_add" enctype="multipart/form-data" action=""
                        method="POST">
                        @csrf
                        <div class="mb-2 form-group">
                            <label class="form-label">عنوان المشروع</label>
                            <input placeholder=" عنوان المشروع" name="title" class="form-control" type="text">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-2 form-group">
                            <label class="form-label"> ميزانية المشروع</label>
                            <input id="phone" placeholder="  ميزانية المشروع  " name="budget" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-2 form-group">
                            <label class="form-label"> مدة المشروع بالايام</label>
                            <input id="email" placeholder="   مدة المشروع بالايام" name="duration" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-2 form-group">
                            <label class="form-label"> وصف توضيحي للمشروع </label>
                            <textarea placeholder="   وصف توضيحي للمشروع " name="desc" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="modal-footer d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> اغلاق</button>
                            <button type="submit" style="background-color: #7212df" class="btn text-white"> نشر</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- edit project  --}}
    <div class="modal fade" id="edit-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"> تعديل مشروع جديد</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form_edit" id="form_edit" enctype="multipart/form-data" action="" method="POST">
                        @csrf
                        <input type="hidden" name="id" id="id" class="form-control">

                        <div class="mb-2 form-group">
                            <label class="form-label"> عنوان المشروع </label>
                            <input id="edit_title" placeholder=" عنوان المشروع " name="title" class="form-control"
                                type="text">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-2 form-group">
                            <label class="form-label"> ميزانية المشروع </label>
                            <input id="edit_budget" placeholder="  ميزانية المشروع" name="budget" class="form-control"
                                type="text">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-2 form-group">
                            <label class="form-label"> مدة المشروع </label>
                            <input id="edit_duration" placeholder="  مدة المشروع " name="duration" class="form-control"
                                type="text">
                            <div class="invalid-feedback"></div>
                        </div>


                        <div class="mb-2 form-group">
                            <label class="form-label"> وصف توضيحي للمشروع </label>
                            <textarea id="edit_desc" placeholder="  وصف توضيحي للمشروع  " name="desc" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="modal-footer d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> اغلاق</button>
                            <button type="submit" style="background-color: #7212df" class="btn text-white">
                                تعديل</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="profile-sidebar">

    {{-- @include('web.partside') --}}
    </div>
    <div class="container mt-5">

  <div class="row">
        <div class="  col-12 col-lg-12 col-xl-12 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header bg-transparent">
                    <div class="row g-3 align-items-center">
                        <div class="col">
                            <h5 class="mb-0">المشاريع </h5>
                        </div>
                        <div class="col">
                            <div class="d-flex align-items-center justify-content-end gap-3 cursor-pointer">
                                <a data-bs-toggle="modal" data-bs-target="#addProject"
                                    style="background-color: rgb(134, 56, 251) ; color:white" href="#"
                                    class="add-product-btn">
                                    <i class="fas fa-plus"></i> إضافة مشروع
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="">
                        <table id="datatable" class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>العنوان</th>
                                    <th style="width: 250px">وصف المشروع</th>
                                    <th>الميزانية</th>
                                    <th>المدة </th>
                                    <th>تاريخ الانتهاء</th>
                                    <th>الحالة </th>
                                    <th>العمليات</th>
                                </tr>
                            </thead>

                            @forelse ($projects as $project)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $project->title }}</td>
                                    <td >{{ $project->description }}</td>
                                    <td>{{ $project->budget }}</td>
                                    <td>{{ $project->duration }}</td>
                                    <td>{{ $project->deadline }}</td>
                                    <td>{{ $project->status }}</td>
                                        <td>

                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                        <a href="javascript:;" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom"
                            title="Views"><i class="bi bi-eye-fill"></i></a>
                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target=""
                            class="text-warning" data-bs-placement="bottom" title="Edit"><i
                                class="bi bi-pencil-fill"></i></a>

                        <form action="" method="POST"
                            style="display: inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-danger border-0 "><i
                                    class="bi bi-trash-fill"></i></button>
                        </form>
                    </div>
                </td>
                                   
                                </tr>
                            @empty
                                <tr>
                                    <td>لايوجد بيانات </td>
                                </tr>
                            @endforelse







                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
  
@endsection
