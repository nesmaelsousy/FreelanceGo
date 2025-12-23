@props(['label'=>' ' , 'name'=>' ','oldimage'=>'','can_del'=>false])
@if($label)
<label for="{{ $label }}">{{ $label }}</label>
@endif
<input type="file" name="{{ $name }}" id="{{ $name }}" {{ $attributes }} class="form-control 
 @error($name)
    is-invalid
@enderror">

@if ($oldimage)
     <div class="position-relative d-inline-block">
        @if($can_del)
        <div  id="del_site_img">x</div>
        @endif
        <img width="100" class="img-thumbnail mt-2 imgg"  src="{{ asset($oldimage) }}" >
     </div>
  
@endif
@error($name)
<div class="invalid-feedback">{{ $message }}</div>
    
@enderror
@push('css')
 <style>
    #DeleteImage {
    position: absolute;
    width: 20px;
    height: 20px;
    font-size: 16px;
    /* background-color:#dd1717; */
    color: #7d0202;
    /* top: 10px;*/
    right: 0px;  
    display: flex;
    justify-content: center;
    text-align: center;
    border-radius: 50%;
    cursor: pointer;
   
 
    }
 </style>

@endpush

