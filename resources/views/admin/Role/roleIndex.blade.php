@extends('admin.dashboard')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card radius-10 w-100">
                <div class="card-header bg-transparent">
                    <h4 class="mb-0">إضافة دور جديد</h4>
                </div>
                {{-- {{ dd($permission) }} --}}
                <div class="card-body">
                    <div class="row g-3">
                        <form action="{{ route('admin.role.create') }}" class="form_add" id="form_add"
                            enctype="multipart/form-data" method="POST">
                            <div class="mb-2 form-group">
                                <label class="form-label">اسم الدور</label>
                                <input placeholder="أدخل اسم الدور" name="name" class="form-control" type="text">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-2 form-group">
                                <h6 style="display:inline-block">الصلاحيات و الأذونات</h6>
                                <div class="mt-3">
                                    @foreach ($permissions as $guard => $perms)
                                        <h6 style="color: #e82424;">{{ __($guard) }}</h6>
                                        @foreach ($perms as $perm)
                                            <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]"
                                                    value="{{ $perm->id }}" id="perm-{{ $perm->id }}">
                                                <label class="form-check-label" for="perm-1">{{ $perm->description }}</label>


                                            </div>
                                        @endforeach
                                </div>
                                    @endforeach
                    </div>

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
    </div>

    <!-- DataTable -->
    <div class="row">
        <div class="col-12 col-lg-12 col-xl-12 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header bg-transparent">
                    <div class="row g-3 align-items-center">
                        <div class="col">
                            <h5 class="mb-0">قائمة الأدوار</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>اسم الدور</th>
                                    <th>مستحق الصلاحية</th>
                                    <th>الصلاحيات والأذونات</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>مدير النظام</td>
                                    <td><span class="badge bg-primary">admin</span></td>
                                    <td>
                                        <div class="product">
                                            <div class="description-box">جميع الصلاحيات</div>
                                            <div class="scroll-box">
                                                <ul class="list-unstyled permissions-list">
                                                    <li>إدارة المستخدمين</li>
                                                    <li>إدارة الأدوار</li>
                                                    <li>إدارة المنتجات</li>
                                                    <li>إدارة الطلبات</li>
                                                    <li>إدارة التقارير</li>
                                                    <li>إدارة الإعدادات</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-3 action-links">
                                            <a class="text-warning edit-btn" data-bs-toggle="modal"
                                                data-bs-target="#editModal">
                                                <i class="bi bi-pencil-fill"></i> تعديل
                                            </a>
                                            <a class="text-danger delete-btn">
                                                <i class="bi bi-trash-fill"></i> حذف
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>مشرف</td>
                                    <td><span class="badge bg-success">moderator</span></td>
                                    <td>
                                        <div class="product">
                                            <div class="description-box">إدارة المستخدمين، إدارة المنتجات</div>
                                            <div class="scroll-box">
                                                <ul class="list-unstyled permissions-list">
                                                    <li>إدارة المستخدمين</li>
                                                    <li>إدارة المنتجات</li>
                                                    <li>عرض التقارير</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-3 action-links">
                                            <a class="text-warning edit-btn" data-bs-toggle="modal"
                                                data-bs-target="#editModal">
                                                <i class="bi bi-pencil-fill"></i> تعديل
                                            </a>
                                            <a class="text-danger delete-btn">
                                                <i class="bi bi-trash-fill"></i> حذف
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>مستخدم</td>
                                    <td><span class="badge bg-info">user</span></td>
                                    <td>
                                        <div class="product">
                                            <div class="description-box">الوصول للواجهة العامة</div>
                                            <div class="scroll-box">
                                                <ul class="list-unstyled permissions-list">
                                                    <li>عرض المنتجات</li>
                                                    <li>إنشاء طلبات</li>
                                                    <li>التقييم والتعليق</li>
                                                    <li>الوصول للملف الشخصي</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-3 action-links">
                                            <a class="text-warning edit-btn" data-bs-toggle="modal"
                                                data-bs-target="#editModal">
                                                <i class="bi bi-pencil-fill"></i> تعديل
                                            </a>
                                            <a class="text-danger delete-btn">
                                                <i class="bi bi-trash-fill"></i> حذف
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Role Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">تعديل الدور</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-form">
                        <div class="mb-3">
                            <label for="edit-name" class="form-label">اسم الدور</label>
                            <input type="text" class="form-control" id="edit-name" name="name"
                                value="مدير النظام">
                        </div>
                        <div class="mb-3">
                            <label for="edit-guard" class="form-label">مستحق الصلاحية</label>
                            <select id="edit-guard" name="guard" class="form-control">
                                <option value="admin" selected>Admin</option>
                                <option value="user">User</option>
                                <option value="moderator">Moderator</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit-permissions" class="form-label">الصلاحيات</label>
                            <div>
                                <h6>الواجهة الإدارية</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="1"
                                        id="edit-perm-1" checked>
                                    <label class="form-check-label" for="edit-perm-1">إدارة المستخدمين</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="2"
                                        id="edit-perm-2" checked>
                                    <label class="form-check-label" for="edit-perm-2">إدارة الأدوار</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="3"
                                        id="edit-perm-3" checked>
                                    <label class="form-check-label" for="edit-perm-3">إدارة المنتجات</label>
                                </div>

                                <h6 class="mt-3">الواجهة العامة</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="7"
                                        id="edit-perm-7" checked>
                                    <label class="form-check-label" for="edit-perm-7">عرض المنتجات</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="8"
                                        id="edit-perm-8" checked>
                                    <label class="form-check-label" for="edit-perm-8">إنشاء طلبات</label>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="edit-id" name="id" value="1">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" id="edit-submit" class="btn btn-primary">تحديث</button>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#datatable').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/ar.json"
                },
                pageLength: 10,
                ordering: true
            });

            // Edit button click handler
            $(document).on('click', '.edit-btn', function() {
                // In a real application, we would load the data via AJAX
                // For this demo, we're using static data
                $('#edit-id').val('1');
                $('#edit-name').val('مدير النظام');
                $('#edit-guard').val('admin');

                // Check all permissions for admin role
                $('#edit-form input[type="checkbox"]').prop('checked', true);
            });

            // Edit form submission
            $('#edit-submit').on('click', function() {
                // In a real application, we would submit the form via AJAX
                alert('تم تحديث الدور بنجاح!');
                $('#editModal').modal('hide');
            });

            // Delete button click handler
            $(document).on('click', '.delete-btn', function() {
                if (confirm('هل أنت متأكد من حذف هذا الدور؟')) {
                    // In a real application, we would send a delete request via AJAX
                    alert('تم حذف الدور بنجاح!');
                }
            });

            // Form submission handler
            $('#form_add').on('submit', function(e) {
                e.preventDefault();
                alert('تم إنشاء الدور بنجاح!');
            });

            // Clear form handler
            $('#clear_btn').on('click', function() {
                $('#form_add')[0].reset();
            });
        });
    </script>
@endsection
