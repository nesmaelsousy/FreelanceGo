@extends('admin.dashboard')

@section('content')
    <div class="table-responsive mt-3">
        <table class="table align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Experience</th>
                    <th>Skills</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>


                @foreach ($freelancers as $freelancer)
                    <tr>
                        <td>{{ $freelancer->id }}</td>
                        <td>
                            {{-- {{ dd($freelancer->id_img ) }}   --}}
                            <div class="d-flex align-items-center gap-3 cursor-pointer">
                                <img src="{{ asset('storage/' . $freelancer->id_img) }}" class="rounded-circle"
                                    width="44" height="44" alt="">
                                <div class="">
                                    <p class="mb-0"> {{ $freelancer->name }}</p>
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
                       
                        <td>
                        
                            <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                <a href="javascript:;" class="text-primary" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" title="Views"><i class="bi bi-eye-fill"></i></a>
                                <a href="javascript:;" class="text-warning" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                <a href="javascript:;" class="text-danger" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" title="Delete"><i class="bi bi-trash-fill"></i></a>
                            </div>
                        </td>
                    </tr>
                @endforeach




            </tbody>
        </table>
     
    </div>
@endsection