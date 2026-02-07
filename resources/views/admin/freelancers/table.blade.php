<table id="myTable" class="table align-middle display">
    <thead class="table-secondary">
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>البريد الالكتروني </th>
            <th>سنوات الخبرة </th>
            <th>المهارات </th>
            <th>نبذة </th>
            <th>رقم الجوال </th>
            <th>اسم الدولة /المدينة</th>
            <th>الاجراءات</th>
        </tr>
    </thead>
    <tbody>


        @foreach ($freelancers as $freelancer)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>

                    {{-- {{ dd($freelancer->id_img ) }}   --}}
                    <div class="d-flex align-items-center gap-3 cursor-pointer">
                        @if ($freelancer->image)
                            <img src="{{ asset('storage/' . $freelancer->image->url) }}" class="rounded-circle"
                                width="44" height="44" alt="">
                        @else
                            <img src="{{ asset('admin_assets_rtl/images/avatars/avatar-removebg-preview.png') }}"
                                class="rounded-circle" width="44" height="44" alt="">
                        @endif

                        <div class="">
                            <p class="mb-0"> {{ $freelancer->fullname }}</p>
                        </div>
                    </div>
                </td>
                <td>{{ $freelancer->email }}</td>
                <td>{{ $freelancer->experience }}</td>
                <td>
                    <div class="d-flex flex-wrap gap-2 w-50">
                        @foreach ($freelancer->skills as $skill)
                            <span class="badge bg-secondary">{{ $skill->name_skill }}</span>
                        @endforeach
                    </div>
                </td>
                <td>{{ $freelancer->bio }}</td>
                <td>{{ $freelancer->phone }}</td>
                <td>{{ $freelancer->country }}</td>

                <td>

                    <div class="table-actions d-flex align-items-center gap-3 fs-6">
                        <a href="javascript:;" class="text-primary" data-bs-toggle="tooltip" data-bs-placement="bottom"
                            title="Views"><i class="bi bi-eye-fill"></i></a>
                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#EditModal{{ $freelancer->id }}"
                            class="text-warning" data-bs-placement="bottom" title="Edit"><i
                                class="bi bi-pencil-fill"></i></a>

                        <form action="{{ route('admin.freelancer.destroy', $freelancer->id) }}" method="POST"
                            style="display: inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-danger border-0 "><i
                                    class="bi bi-trash-fill"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach




    </tbody>
</table>
