@extends('admin.layouts.app')
@push('pageCss')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/libs/quill/typography.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/libs/quill/katex.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/libs/quill/editor.css') }}"/>
@endpush
@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                            Content Settings
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-3">
        <form class="row g-3" action="{{ route('admin.system-settings.content') }}" method="POST"
              enctype="multipart/form-data">
            @csrf
            @foreach(\App\Enums\SystemSettingEnum::contentSettings() as $case)
                <div class="col-md-4">
                    @include('admin.partials.textarea.editor', [
                           'name' => $case->value,
                           'value' => $contentSettings->where('key', $case)->first()?->value,
                           'label' => $case->label(),
                           'required' => true,
                       ])
                </div>
            @endforeach
            <div class="col-md-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
            </div>
        </form>
    </div>
@endsection
@push('pageJs')
    <script src="{{ asset('assets/admin/vendor/libs/quill/katex.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/libs/quill/quill.js') }}"></script>
@endpush
