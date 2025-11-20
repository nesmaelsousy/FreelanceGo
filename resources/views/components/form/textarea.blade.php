@props(['label'=>'',
    'name'=>'',
   'placeholder'=>'', 
   'oldVal'=>'',
   'rows'=>''
   ])
     @if($label)
       <label for="name" class="from-label">{{ $label }}</label>
   @endif
    <textarea class="form-control @error($name)
      is-invalid
    @enderror" id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
     placeholder="{{ $placeholder }}">{{ $oldVal }}</textarea>
       @error($name)
           <div class="invalid-feedback"><span class=" text-danger">{{ $message }}</span></div>
               
           @enderror