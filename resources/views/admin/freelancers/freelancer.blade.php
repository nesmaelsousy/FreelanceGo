@extends('admin.dashboard')

@section('content')
<div class="searchBlock card">
    <div class="card-header">
        <h6 class="mb-0"><i class="bi bi-filter"></i> التصفية</h6>
    </div>
    {{-- البحث  --}}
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
    <!-- table -->
    @include('admin.freelancers.table')
    <!-- end table -->
</div>
<div class="d-flex justify-content-end">
    <button class="btn text-white" style="background-color: #7212df;" data-bs-toggle="modal"
        data-bs-target="#messageModal">
        <i class="bi bi-chat"></i>
        ارسال رسالة
    </button>
</div>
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
                    @include('admin.freelancers._form')
                </form>
            </div>



        </div>
    </div>
</div>
<!-- send message to freelancers -->
@include('admin.freelancers.sendMessage')
<!--  -->
<!-- edit freelancer  -->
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
                    @include('admin.freelancers._form', ['freelancer'=>$freelancer])
                </form>

            </div>
        </div>
    </div>
</div>
@endforeach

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

    $(document).ready(function() {
        // استخدم الهوية الصحيحة: avatarFreelancer (وليست avatar)
        $('#avatarFreelancer').on('change', function() {
            let file = this.files[0];

            // تحقق من وجود ملف
            if (!file) return;

            let reader = new FileReader();
            reader.onload = function(e) {
                // تصحيح اسم الكلاس: .img-avatar (وليس img-avatar بدون نقطة)
                $('.img-avatar').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection