<div class="modal fade p-3" id="showModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">عرض بيانات العميل</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- الصورة -->
                <div class="text-center mb-4">
                    @if ($user->image)
                        <img src="{{ asset('storage/'.$user->image->url) }}"
                             class="rounded-circle img-thumbnail"
                             width="180" height="180" alt="">
                    @else
                        <img src="{{ asset('admin_assets_rtl/images/avatars/avatar-removebg-preview.png') }}"
                             class="rounded-circle img-thumbnail"
                             width="180" height="180" alt="">
                    @endif
                </div>

                <!-- البيانات -->
                <ul class="list-group list-group-flush">

                    <li class="list-group-item d-flex justify-content-between">
                        <strong>الاسم</strong>
                        <span>{{ $user->fullname }}</span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between">
                        <strong>البريد الإلكتروني</strong>
                        <span>{{ $user->email }}</span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between">
                        <strong>رقم الهاتف</strong>
                        <span>{{ $user->phone }}</span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between">
                        <strong>الدولة</strong>
                        <span>{{ $user->country }}</span>
                    </li>

                    <li class="list-group-item">
                        <strong>النبذة</strong>
                        <p class="mb-0 mt-1">{{ $user->bio }}</p>
                    </li>

                </ul>

            </div>
        </div>
    </div>
</div>
