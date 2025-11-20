  @props(['label' => '', 'name' => '', 'placeholder' => '', 'oldval' => '', 'type' => 'text', 'unselect' => ''])

  @if ($label)
      <label for="name" class="from-label">{{ $label }}</label>
  @endif
  <select   {{ $attributes }}
  class="form-control mt-1  @error($name)
            is-invalid
        @enderror" 
        name="{{ $name }}" id="{{ $name }}" >
        <option value="">{{ $unselect }}</option>
          
    </select>
 
  @error($name)
      <div class="invalid-feedback"><span class=" text-danger">{{ $message }}</span></div>
  @enderror
