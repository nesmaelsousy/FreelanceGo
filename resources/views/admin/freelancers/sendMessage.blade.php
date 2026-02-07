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