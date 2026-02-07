@php
$freelancer = $freelancer ?? null;
$isEdit = isset($freelancer)
@endphp

<div class="d-flex justify-content-between align-items-center m-2">
    {{-- الصورة  --}}
    <div class="image">
        <label for="avatarFreelancer" class="cursor-pointer">
            <img class="img-avatar" style="object-fit:cover;"
                src="{{ $isEdit && $freelancer->image?
                   asset('storage/' . $freelancer->image->url):
                   asset('admin_assets_rtl/images/avatars/image.png') }}"
                class=" rounded-1 border border-3 border-white" width="170" height="170"
                alt="صورة البروفايل">
        </label>
        <input type="file" name="avatar" id="avatarFreelancer" class="d-none avatar-input"
            accept=".jpg,.png,.jpeg,.svg">


    </div>

    <div class="ms-1">
        <div class="m-2">
            <x-form.input label="الاسم بالكامل " type="text" name="fullname"
                placeholder="اسم المستقل" :oldVal="old('fullname', $freelancer->fullname??'')" />
        </div>
        <div class="m-2">
            <x-form.input label=" البريد الالكتروني  " type="email" name="email"
                placeholder="@gmail.com" :oldVal="old('email', $freelancer->email??'')" />
        </div>
    </div>
</div>

<hr>
<div class="form-group">
    <h6><i class="fas fa-tags"></i> **مجالات التخصص </h6>
    <div class="categories-grid d-flex flex-wrap gap-1 mb-3">
        @foreach ($skills as $skill)
        <div class="category-item mb-1" style="width: 48%; ">
            <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                {{ in_array($skill->id, old('skills', optional($freelancer)->skills?->pluck('id')->toArray() ?? []))
        ? 'checked' : '' }}>
            <!-- <input type="checkbox" name="skills[]" value={{ $skill->id }}
            {{ $isEdit && $freelancer->skills->contains($skill->id) ? 'checked' : '' }}

              > -->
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

            {{ old('experience', $freelancer->experience ?? '') == $value ? 'selected' : '' }}>
            {{ $key }}
        </option>
        @endforeach
    </select>
</div>
<div class="form-group mt-3">
    <x-form.input name="phone" label="رقم الجوال" :oldVal="old('phone', $freelancer->phone??'')" />
</div>
<div class="form-group mt-3">
    <x-form.input name="country" label="اسم الدولة \المدينة" :oldVal="old('country', $freelancer->country??'')" />
</div>
<div class="form-group mt-3">
    <x-form.textarea name="bio" label="نبذة شخصية " :oldVal="old('bio', $freelancer->bio??'')" rows="5" />
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
    <button type="submit" class="btn text-white" style="background-color: #7212df;">ارسال
    </button>
</div>