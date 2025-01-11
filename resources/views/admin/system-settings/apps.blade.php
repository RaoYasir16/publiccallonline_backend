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
                            Apps Settings
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-3">
        <form class="row g-3" action="{{ route('admin.system-settings.apps') }}" method="POST"
              enctype="multipart/form-data">
            @csrf
            {{--       Maintainance Mode         --}}
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title">Maintenance Mode
                            <small>(Apps will stop working with Maintenance Message)</small>
                        </h5>
                        @include('admin.partials.switches.success-switch', [
                            'name' => \App\Enums\SystemSettingEnum::MAINTENANCE_MODE->value,
                            'checked' => $appsSettings->where('key', \App\Enums\SystemSettingEnum::MAINTENANCE_MODE)->first()?->value ?? false,
                        ])
                    </div>
                </div>
            </div>
            {{--       App Store Settings         --}}
            <div class="col-md-6">
                @php($appStoreSettings = json_decode($appsSettings->where('key', \App\Enums\SystemSettingEnum::APP_STORE_CONFIG)->first()?->value))
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title">App Store Settings</h5>
                        @include('admin.partials.switches.success-switch', [
                            'name' => "app_store_status",
                            'checked' => $appStoreSettings->status ?? false,
                        ])
                    </div>
                    <div class="card-body">
                        @include('admin.partials.inputs.input-field', [
                            'name' => "app_store_min_version",
                            'value' => $appStoreSettings->min_version ?? "0.0.0",
                            'label' => "Min Version",
                            'required' => true,
                        ])
                        @include('admin.partials.inputs.input-field', [
                            'name' => "app_store_link",
                            'value' => $appStoreSettings->link ?? "https://apps.apple.com",
                            'label' => "App Store Link",
                            'required' => true,
                        ])
                    </div>
                </div>
            </div>
            {{--       Play Store Settings         --}}
            <div class="col-md-6">
                @php($playStoreSettings = json_decode($appsSettings->where('key', \App\Enums\SystemSettingEnum::PLAY_STORE_CONFIG)->first()?->value))
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title">Play Store Settings</h5>
                        @include('admin.partials.switches.success-switch', [
                           'name' => "play_store_status",
                           'checked' => $playStoreSettings->status ?? false,
                       ])
                    </div>
                    <div class="card-body">
                        @include('admin.partials.inputs.input-field', [
                            'name' => "play_store_min_version",
                            'value' => $playStoreSettings->min_version ?? "0.0.0",
                            'label' => "Min Version",
                            'required' => true,
                        ])
                        @include('admin.partials.inputs.input-field', [
                            'name' => "play_store_link",
                            'value' => $playStoreSettings->link ?? "https://play.google.com/store",
                            'label' => "App Store Link",
                            'required' => true,
                        ])
                    </div>
                </div>
            </div>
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
