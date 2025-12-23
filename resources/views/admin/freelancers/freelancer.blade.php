@extends('admin.dashboard')

@section('content')
    <div class="searchBlock card">
        <div class="card-header">
            <h6 class="mb-0"><i class="bi bi-filter"></i> التصفية</h6>
        </div>
        {{--  البحث  --}}
        <div class="card-body">
            <form action="{{ route('admin.freelancer.index') }}" method="GET" id="form_search" class="form_search">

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
                style="background-color: #7212df;"><i class="bi bi-plus-circle"></i> اضافة مستقل </button>
        </div>
        @include('admin.freelancers.tabel')

    </div>
    <div class="d-flex justify-content-end">
        <button class="btn text-white" style="background-color: #7212df;" data-bs-toggle="modal"
            data-bs-target="#messageModal">
            <i class="bi bi-chat"></i>
            ارسال رسالة
        </button>
    </div>
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> ارسال رسالة الى المستقليين </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('message.submitToFreelance') }}" method="POST">
                        @csrf
                        <div class="m-2">
                            <x-form.input label="عنوان الرسالة " name="TitleMessage" />
                        </div>
                        <div class="m-2">
                            <x-form.textarea label="محتوى الرسالة " name="ContentMessage" rows="10" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                            <button type="submit" class="btn text-white" style="background-color: #7212df;">ارسال </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @foreach ($freelancers as $freelancer)
        <div class="modal fade p-3 " id="EditModal{{ $freelancer->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content ">
                    <div class="modal-header">

                        <h5 class="modal-title"> نموذج تعديل </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.freelancer.update', $freelancer->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="d-flex justify-content-between align-items-center m-2">
                                {{--  الصورة  --}}
                                <div class="image">
                                    <label for="avatar" class="cursor-pointer">
                                        <img name="avatar" style="object-fit:cover;"
                                            src="{{ asset('storage/' . $freelancer->id_img) }}"
                                            class=" rounded-1 border border-3 border-white" width="170" height="170"
                                            alt="صورة البروفايل">
                                    </label>

                                </div>

                                <div class="ms-1">
                                    <div class="m-2">
                                        <x-form.input label="الاسم بالكامل " type="text" name="fullname"
                                            placeholder="اسم المستقل" :oldVal="old('fullname', $freelancer->fullname)" />
                                    </div>
                                    <div class="m-2">
                                        <x-form.input label=" البريد الالكتروني  " type="email" name="email"
                                            placeholder="@gmail.com" :oldVal="old('email', $freelancer->email)" disable='true' disabled />
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="form-group">
                                <h6><i class="fas fa-tags"></i> **مجالات التخصص </h6>
                                <div class="categories-grid d-flex flex-wrap gap-1 mb-3">
                                    @foreach ($skills as $skill)
                                        <div class="category-item mb-1" style="width: 48%; ">
                                            <input type="checkbox" name="skills[]" value={{ $skill->id }}
                                                {{ $freelancer->skills->contains($skill->id) ? 'checked' : '' }}>
                                            <label> {{ $skill->name_skill }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label m-2 text-bold" for="experience"><i
                                        class="fas fa-chart-line"></i>
                                    <h6> **سنوات الخبرة </h6>
                                </label>
                                <select id="experience" name="experience" class="form-control">
                                    <option value="">اختر عدد سنوات الخبرة </option>


                                    @foreach ($experiences as $value => $key)
                                        <option value="{{ $value }}"
                                            {{ old('experience', $freelancer->experience) == $value ? 'selected' : '' }}>
                                            {{ $key }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mt-3">
                                <x-form.input name="phone" label="رقم الجوال" :oldVal="old('phone', $freelancer->phone)" />
                            </div>
                            <div class="form-group mt-3">
                                <x-form.input name="country" label="اسم الدولة \المدينة" :oldVal="old('country', $freelancer->country)" />
                            </div>
                            <div class="form-group mt-3">
                                <x-form.textarea name="bio" label="نبذة شخصية " :oldVal="old('bio', $freelancer->bio)" rows="5" />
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
    @endforeach



    {{-- اضافة حقل --}}
    <div class="modal fade p-3" id="AddModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> اضافة مستقل جديد </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form action="{{ route('admin.freelancer.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- صورة الشخصية --}}
                        <div class="d-flex justify-content-around align-items-center">
                            <div class="personalImage text-center">
                                <label for="avatar" class="cursor-pointer">
                                    <img name="avatar" class="img-avatar"
                                        src="{{ asset('admin_assets_rtl/images/avatars/image.png') }}"
                                        alt="الصورة الشخصية" width="200" height="200">
                                </label>
                                <div class="mt-2">
                                    <small class="text-center">الصورة الشخصية (انقر على الصورة لتغييرها)</small>
                                </div>
                                <div class="d-none">
                                    <x-form.file accept=".jpg,.png,.svg,.jpeg" name="avatar" id="avatar" />
                                </div>
                            </div>

                            {{-- التوثيق --}}
                            <div class="registration">
                                <x-form.file label="صورة الهوية" name="id_img" />
                                <br>
                                <x-form.file label="صورة الهوية مع صاحبها" name="self_img" />
                            </div>
                        </div>

                        <hr>

                        <div class="row mx-auto">

                            <div class="row ms-1">
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="الاسم بالكامل" type="text" name="fullname"
                                        placeholder="اسم المستقل" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="البريد الالكتروني" type="email" name="email"
                                        placeholder="@gmail.com" />
                                </div>
                            </div>

                            <div class="row ms-1">
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="رقم الهاتف" type="text" name="phone"
                                        placeholder="رقم الهاتف" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="المدينة" type="text" name="country"
                                        placeholder="المدينة / الدولة" />
                                </div>
                            </div>

                            <div class="row ms-1">
                                <div class="col-md-6 mb-3">
                                    <p><i class="fas fa-tags"></i> اختر مجالات تخصصك</p>
                                    <div class="categories-grid">
                                        @foreach ($skills as $skill)
                                            <div class="category-item">
                                                <input type="checkbox" name="skills[]" value="{{ $skill->id }}">
                                                <label>{{ $skill->name_skill }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>سنوات الخبرة</label>
                                    <select name="experience" class="form-control">
                                        @foreach ($experiences as $value => $key)
                                            <option value="{{ $value }}">{{ $key }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <x-form.textarea label="نبذة شخصية" rows="5" name="bio" placeholder="" />
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                            <button type="submit"  class="btn text-white"
                                style="background-color: #7212df;">
                                اضافة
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
    </script>
@endsection
