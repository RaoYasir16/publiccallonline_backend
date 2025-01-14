<div class="text-center mb-4">
    <h3 class="address-title mb-2">{{ $title ?? "Form Title" }}</h3>
</div>
<form id="modalForm" class="row g-3" action="{{ $actionRoute }}" method="POST">
    @csrf
    @method($actionMethod)
    <div class="col-md-12">
        @include('admin.partials.selects.enum-select-field', [
               'name' => 'status',
               'label' => "Status",
               'required' => true,
               'options' => \App\Enums\Freelancer\RequestStatusEnum::cases(),
               'value' => isset($item) ? $item->status : "",
           ])
    </div>
    <div class="col-md-12">
        @include('admin.partials.textarea.textarea-field', [
               'name' => 'notes',
               'value' => isset($item) ? $item->notes : "",
               'label' => "Notes",
           ])
    </div>
    <div class="col-12 text-center">
        <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
        <button
            type="reset"
            class="btn btn-label-secondary"
            data-bs-dismiss="modal"
            aria-label="Close">
            Cancel
        </button>
    </div>
</form>
