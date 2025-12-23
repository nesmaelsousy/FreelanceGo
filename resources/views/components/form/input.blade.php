   @props(['label'=>'',
   'name'=>'',
   'placeholder'=>'', 
   'oldVal'=>'',
   'type'=>'text'
   ]) 
   
   @if($label)
       <label for="name" class="form-label">{{ $label }}</label>

   @endif
        <input class="form-control mt-1 @error($name)
            is-invalid
        @enderror"
         name="{{ $name }}" value="{{ $oldVal }}" placeholder="{{ $placeholder }}"  type="{{ $type }}" {{ $attributes }}>
           @error($name)
           <div class="invalid-feedback"><span class=" text-danger">{{ $message }}</span></div>
               
           @enderror