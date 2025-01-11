@extends('admin.layouts.app')
@push('pageCss')
@endpush
@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                            Social Login Settings
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-3">
        <form class="row g-3" action="{{ route('admin.system-settings.social-login') }}" method="POST"
              enctype="multipart/form-data">
            @csrf
            {{--       Apple Settings         --}}
            <div class="col-md-6">
                @php($appleLoginConfig = json_decode($socialLoginSettings->where('key', \App\Enums\SystemSettingEnum::APPLE_LOGIN_CONFIG)->first()?->value))
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title">Apple Login Settings</h5>
                        @include('admin.partials.switches.success-switch', [
                           'name' => "apple_status",
                           'checked' => $appleLoginConfig->status ?? false,
                       ])
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                @include('admin.partials.inputs.input-field', [
                                    'name' => "apple_client_id",
                                    'value' => $appleLoginConfig->client_id ?? "XXXXX",
                                    'label' => "Client Id",
                                    'required' => true,
                                ])
                            </div>
                            <div class="col-md-6">
                                @include('admin.partials.inputs.input-field', [
                                    'name' => "apple_team_id",
                                    'value' => $appleLoginConfig->team_id ?? "XXXXX",
                                    'label' => "Team Id",
                                    'required' => true,
                                ])
                            </div>
                            <div class="col-md-6">
                                @include('admin.partials.inputs.input-field', [
                                    'name' => "apple_key",
                                    'value' => $appleLoginConfig->key ?? "XXXXX",
                                    'label' => "Key",
                                    'required' => true,
                                ])
                            </div>
                            <div class="col-md-6">
                                @include('admin.partials.inputs.input-field', [
                                    'name' => "apple_service_file",
                                    'value' => \Illuminate\Support\Facades\Storage::disk('public')->url($appleLoginConfig->service_file ?? "") ?? "XXXXX",
                                    'label' => "Service File",
                                    'type' => 'file',
                                    'isPicture' => false
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{--       Google Settings         --}}
            <div class="col-md-6">
                @php($googleLoginConfig = json_decode($socialLoginSettings->where('key', \App\Enums\SystemSettingEnum::GOOGLE_LOGIN_CONFIG)->first()?->value))
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title">Google Login Settings</h5>
                        @include('admin.partials.switches.success-switch', [
                            'name' => "google_status",
                            'checked' => $googleLoginConfig->status ?? false,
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
@endpush
