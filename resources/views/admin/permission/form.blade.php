 <div  style="padding: 2rem; ">
                <div class="alert_message text-danger w-100 rounded-xl d-none" style="background: #ffafaf;">
                </div>

                <div class="mb-3">
                     <span class="text-danger">*</span>
                    <x-form.input label="اسم الصلاحية" type="text" name="name" placeholder="اسم الصلاحية " :oldVal="old('name',$permission->name)" />
                   
                </div>

                <div class="mb-3">
                     <span class="text-danger">*</span>
                    <x-form.textarea label="وصف الصلاحية" name="description" rows="3"
                        placeholder="وصف مختصر للصلاحية..." :oldVal="old('description',$permission->description)" />
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="permission_holder" class="form-label" style="font-weight: 600; color: #333;">مستحق
                                الصلاحية <span class="text-danger">*</span></label>
                            <select  class="form-select @error('guard')
                                is-invalid
                            @enderror" id="permission_holder" name="guard"
                                style="border: 2px solid #e9ecef; border-radius: 10px; padding: 0.75rem 1rem;">
                                <option value="">اختر المستحق</option>
                                @foreach ($guards as $key => $value)
                                
                                    <option  value="{{ $value }}">{{ __($key) }}</option>
                                @endforeach
                            </select>
                              @error('guard')
                               <div class="invalid-feedback"><span class=" text-danger">{{ $message }}
                                </span></div>
               
                                  @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="permission_group" class="form-label" style="font-weight: 600; color: #333;">مجموعة
                                الصلاحية <span class="text-danger">*</span></label>
                            <select class="form-select @error('model')
                                is-invalid
                            @enderror" id="permission_group" name="model"
                                style="border: 2px solid #e9ecef; border-radius: 10px; padding: 0.75rem 1rem;">
                                <option value="">اختر المجموعة</option>
                                @foreach ($models as $key => $value)
                                    <option  value="{{old('model',$value)  }}">{{ $key }}</option>
                                @endforeach
                            </select>
                             @error('model')
                               <div class="invalid-feedback"><span class=" text-danger">{{ $message }}
                                </span></div>
               
                                  @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer"
                style="border-top: 1px solid #dee2e6; padding: 1.2rem; background: white; border-radius: 0 0 15px 15px;">
                 <a class="btn rounded btn-secondary" href="{{ route('admin.permission.index') }}">
                                        <i class="bi bi-arrow-right-circle"></i>
                                         جميع الصلاحيات
                                    </a>