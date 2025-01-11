<label class="switch switch-success me-5">
    <input type="checkbox" class="switch-input" name="{{ $name ?? "" }}" {{ (isset($checked) && $checked == true) ? "checked" : "" }}>
    <span class="switch-label">{{ $label ?? "" }}</span>
    <span class="switch-toggle-slider">
      <span class="switch-on">
        <i class="ti ti-check"></i>
      </span>
      <span class="switch-off">
        <i class="ti ti-x"></i>
      </span>
    </span>
</label>
