<label class="form-label">
    {{ $label ?? "" }}
    @if(isset($required) && $required)
        <span class="text-danger">*</span>
    @endif
</label>
<input
    type="{{ (isset($type) && $type === "date") ? "text" : ($type ?? "text")  }}"
    name="{{ $name ?? "" }}"
    class="form-control {{  "bs-date-input-" . $name }} {{ $classes ?? "" }}"
    placeholder="{{ $label ?? "" }}"
    value="{{ $value ?? "" }}"
    {{ (isset($required) && $required) ? "required" : '' }}
    {{ (isset($disabled) && $disabled) ? "disabled" : '' }}
    autocomplete="new-password"
/>
@if(isset($type) && $type == 'file' && isset($value) && $value != '')
    <!-- Display image -->
    <div class="py-2 d-flex justify-content-center">
        <img loading="lazy" src="{{ asset(\Illuminate\Support\Facades\Storage::url($value)) }}" alt="Image" height="75px"/>
    </div>
@endif
@if(isset($type) && $type === "date")
    <script type="text/javascript">
        $('.{{ "bs-date-input-" . $name }}').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
        });
    </script>
@endif
