@extends('admin.dashboard')

@section('content')
    <div class="searchBlock card">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-filter"></i> التصفية</h6>
        </div>
        {{--  البحث  --}}
        <div class="card-body">
            <form action="{{ route('admin.user.index') }}" method="GET" id="form_search" class="form_search">

                <div class="row g-3">
                    <div class="col-md-4">
                        <x-form.input name="fullname" label="الاسم الكامل للمستخدم" placeholder="الاسم الكامل للمستخدم"
                            value="{{ request()->fullname }}" />
                    </div>
                    <div class="col-md-4">
                        <x-form.input name="email" label="البريد الالكتروني " placeholder="البريد الاكلتروني "
                            value="{{ request()->email }}" />
                    </div>
                    <div class="col-md-4">
                        <x-form.input name="phone" label="رقم الهاتف (بدون مقدمة الدولة)" placeholder="رقم الهاتف"
                            value="{{ request()->phone }}" />
                    </div>
                </div>
                <div class=" row mt-4">
                    <div class="col-md-3">
                        <x-form.input name="country" label="اسم الدولة " value="{{ request()->country }}"
                            placeholder="الدولة/المدينة" />
                    </div>
                </div>
                <div class=" my-3 d-flex gap-2">
                    <button type="submit" id="create_btn" style="background-color: #7212df" class="btn text-white col-6">
                        <i class="bi bi-search"></i>
                        بحث </button>
                    <button id="clear_btn" class="btn btn-secondary col-6" type="button"><i
                            class="bi bi-arrow-clockwise"></i> إعادة تعيين</button>
                </div>
            </form>
        </div>
    </div>
    <div class="table-responsive mt-3">
        <div class="add d-flex justify-content-end">
            <button class="btn  text-white " data-bs-toggle="modal" data-bs-target="#AddModal"
                style="background-color: #7212df;"><i class="bi bi-plus-circle"></i> اضافة عميل </button>
        </div>
        @include('admin.Users.table')
    </div>
    <div class="d-flex justify-content-end">
        <button class="btn text-white" style="background-color: #7212df;" data-bs-toggle="modal"
            data-bs-target="#messageModal">
            <i class="bi bi-chat"></i>
            ارسال رسالة
        </button>
    </div>
    {{--  ارسال الرسالة للعملاء --}}
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> ارسال رسالة الى العملاء </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('message.submitToUser') }}" method="POST">
                        @csrf
                        <div class="m-2">
                            <x-form.input label="عنوان الرسالة " name="TitleMessage" />
                        </div>
                        <div class="m-2">
                            <x-form.textarea label="محتوى الرسالة " name="ContentMessage" rows="10" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                            <button type="submit" class="btn text-white" style="background-color: #7212df;">ارسال
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    {{-- تعديل على حقل  --}}
    @foreach ($users as $user)
        <div class="modal fade p-3" id="EditModal{{ $user->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content ">
                    <div class="modal-header">
                        <h5 class="modal-title"> نموذج تعديل </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-body">

                            <div class="d-flex justify-content-between align-items-center m-2">

                                {{--  الصورة  --}}
                                <div class="image">
                                    <label for="avatar" class="cursor-pointer">
                                        <img name="avatar" style="object-fit:cover;"
                                            src="{{ asset('storage/' . $user->id_img) }}"
                                            class="rounded-1 border border-3 border-white" width="170" height="170">
                                    </label>
                                </div>

                                <div class="ms-1">
                                    <div class="m-2">
                                        <x-form.input label="الاسم بالكامل " type="text" name="fullname"
                                            placeholder="اسم المستقل" :oldVal="old('fullname', $user->fullname)" />
                                    </div>

                                    <div class="m-2">
                                        <x-form.input label=" البريد الالكتروني  " type="email" name="email"
                                            placeholder="@gmail.com" :oldVal="old('email', $user->email)" disabled />
                                    </div>
                                </div>

                            </div>
                            <div class="m-2">
                                <x-form.textarea label="نبذة " type="text" name="bio" :oldVal="old('bio', $user->bio)"
                                    row="5" />
                            </div>
                            <div class="m-2">
                                <x-form.input label="رقم الجوال " type="text" name="phone" :oldVal="old('phone', $user->phone)" />
                            </div>
                            <div class="m-2">
                                <x-form.input label="اسم الدولة  " type="text" name="country" :oldVal="old('country', $user->country)" />
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                            <button type="submit" class="btn text-white"
                                style="background-color: #7212df;">ارسال</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endforeach

    {{-- اضافة حقل --}}
    <div class="modal fade p-3 " id="AddModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title"> اضافة عميل جديد </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- صورة الشخصية --}}
                        <div class=" d-flex justify-content-around align-items-center ">
                            <div class="personalImage text-center">
                                <label for="avatar" class="cursor-pointer">
                                    <img name="avatar" class="img-avatar" src="{{ asset('admin_assets_rtl/images/avatars/image.png') }}"
                                        alt="الصورة الشخصية " width="200" height="200">
                                </label>
                                <div class="mt-2">
                                    <small class="text-center">الصورة الشخصية (انقر على الصورة لتغييرها ) </small>
                                </div>
                                <div class="d-none">
                                    <x-form.file accept=".jpg,.png,.svg,.jpeg" name="avatar"  id="avatar"/>
                                </div>
                            </div>
                            {{-- التوثيق --}}
                            <div class="registration">
                                <x-form.file label="صورة الهوية " name="id_img" />
                                <br>
                                <x-form.file label="صورة الهوية مع صاحبها" name="self_img" />
                            </div>
                        </div>

                        <hr>
                        <div class="row mx-auto">
                            <div class="row ms-1">
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="الاسم بالكامل " type="text" name="fullname"
                                        placeholder="اسم المستقل" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <x-form.input label=" البريد الالكتروني  " type="email" name="email"
                                        placeholder="@gmail.com" />
                                </div>
                            </div>
                            <div class="row ms-1">
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="رقم الهاتف " type="text" name="phone"
                                        placeholder="رقم الهاتف " />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="  المدينة  " type="text" name="country"
                                        placeholder="المدينة / الدولة " />
                                </div>
                            </div>
                            <div class="row ms-1">
                                <div class="col-md-12 mb-3">
                                    <x-form.textarea label=" نبذة شخصية" rows="5" name="bio" placeholder="" />
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                            <button type="submit" class="btn text-white" style="background-color: #7212df;">اضافة
                            </button>
                        </div>
                    </form>


                </div>



            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                language: {
                    sProcessing: "جارٍ التحميل...",
                    sLengthMenu: "إظهار _MENU_ صفوف",
                    sZeroRecords: "لا توجد بيانات",
                    sInfo: "عرض _START_ إلى _END_ من أصل _TOTAL_ صف",
                    sInfoEmpty: "عرض 0 إلى 0 من أصل 0",
                    sSearch: "بحث:",
                    oPaginate: {
                        sNext: "التالي",
                        sPrevious: "السابق"
                    }
                },
                lengthMenu: [
                    [10, 25, 50],
                    [10, 25, 50]
                ]
            });
        });
        document.querySelector('#clear_btn').onclick = function(e) {
            e.preventDefault();
            document.querySelectorAll('#form_search input').forEach(input => {
                input.value = '';
            });
            document.querySelectorAll('#form_search select').forEach(select => {
                select.value = 'selected';
            });
            document.querySelectorAll('.form_search input[type="checkbox"], .form_search input[type="radio"]').forEach(
                el => {
                    el.checked = false;
                });
        }
        // الصورة الشخصية 
        $(document).ready(function() {
            $('#avatar').on('change', function() {
                let file = this.files[0];

                let reader = new FileReader();
                reader.onload = function(e) {
                    $('.img-avatar').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);

            });
        });


    </script>
@endsection
