    <table id="myTable" class="table align-middle display">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد الالكتروني</th>
                    <th>رقم الجوال </th>
                    <th>اسم الدولة </th>
                    <th>نبذة </th>
                    <th>الاجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3 cursor-pointer">
                                @if($user->image)
                                <img src="{{ asset('storage/'.$user->image->url) }}" class="rounded-circle" width="44"
                                    height="44" alt="">
                                @else
                                <img src="{{ asset('admin_assets_rtl/images/avatars/avatar-removebg-preview.png') }}" class="rounded-circle" width="44"
                                    height="44" alt="">
                                @endif
                                <div>
                                    <p class="mb-0"> {{ $user->fullname }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->country }}</td>
                        <td>{{ $user->bio }}</td>
                        <td>
                            <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                <a href="javascript:;" class="text-primary" data-bs-toggle="modal" 
                                data-bs-target="#showModal{{ $user->id }}"
                                    data-bs-placement="bottom" title="Views"><i class="bi bi-eye-fill"></i></a>
                                <a href="javascript:;" data-bs-toggle="modal" 
                                data-bs-target="#EditModal{{ $user->id }}"
                                    class="text-warning" data-bs-placement="bottom" title="Edit"><i
                                        class="bi bi-pencil-fill"></i></a>
                                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST"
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