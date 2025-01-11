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
    @if (isset($isPicture) && $isPicture)
        <!-- Display image -->
        <div class="py-2 d-flex justify-content-center">
            <img loading="lazy" src="{{ $value }}" alt="Image" height="75px"/>
        </div>
    @else
        <div class="d-flex justify-content-center my-2">
            <a href="{{ $value }}" target="_blank" class="btn btn-primary btn-sm">
                <i class="fas fa-eye"></i>
            </a>
        </div>
    @endif
@endif
@if(isset($type) && $type === "date")
    <script type="text/javascript">
        $('.{{ "bs-date-input-" . $name }}').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
        });
    </script>
@endif
