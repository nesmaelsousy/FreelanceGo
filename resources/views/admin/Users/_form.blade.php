@php
$isEdit = isset($user);
@endphp

<div class=" text-center mb-3">
    <label class="cursor-pointer">
        <img class="img-avatar rounded-circle"
            width="200" height="200"
            src="{{ $isEdit && $user->image
                    ? asset('storage/'.$user->image->url)
                    : asset('admin_assets_rtl/images/avatars/image.png') }}">

        <input type="file" name="avatar" id="avatar"  class="d-none avatar-input"
            accept=".jpg,.png,.jpeg,.svg">
    </label>
    <span class=" d-block text-center">"{{ $isEdit && $user->image ? 'انقر على الصورة لتغييرها ' : 
            'اختر صورة'}}"</span>
</div>


<x-form.input label="الاسم بالكامل" name="fullname"
    :oldVal="$isEdit ? $user->fullname : old('fullname')" />

<x-form.input label="البريد الإلكتروني" name="email"
    :oldVal="$isEdit ? $user->email : old('email')" />

<x-form.textarea label="نبذة" name="bio" rows="5"
    :oldVal="$isEdit ? $user->bio : old('bio')" />

<x-form.input label="رقم الجوال" name="phone"
    :oldVal="$isEdit ? $user->phone : old('phone')" />

<x-form.input label="اسم الدولة" name="country"
    :oldVal="$isEdit ? $user->country : old('country')" />
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
    <button type="submit" class="btn text-white"
        style="background-color: #7212df;">{{ $type ?? 'اضافة '}}</button>
</div>