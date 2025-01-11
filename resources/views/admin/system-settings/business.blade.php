@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                            Business Settings
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-3">
        <form class="row g-3" action="{{ route('admin.system-settings.business') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @foreach(\App\Enums\SystemSettingEnum::businessSettings() as $case)
                @if($case == \App\Enums\SystemSettingEnum::COMPANY_LOGO)
                    <div class="col-md-6">
                        @include('admin.partials.inputs.input-field', [
                            'name' => $case->value,
                            'value' => $businessSettings->where('key', $case)->first()?->company_logo_url,
                            'label' => $case->label() . " (1:1 Square Image)",
                            'type' => "file"
                        ])
                    </div>
                    <div class="col-md-6"></div>
                @elseif($case == \App\Enums\SystemSettingEnum::COMPANY_ADDRESS)
                    <div class="col-md-6">
                        @include('admin.partials.textarea.textarea-field', [
                            'name' => $case->value,
                            'value' => $businessSettings->where('key', $case)->first()?->value,
                            'label' => $case->label(),
                            'required' => true,
                        ])
                    </div>
                @else
                    <div class="col-md-6">
                        @include('admin.partials.inputs.input-field', [
                            'name' => $case->value,
                            'value' => $businessSettings->where('key', $case)->first()?->value,
                            'label' => $case->label(),
                            'required' => true,
                            'type' => ($case == \App\Enums\SystemSettingEnum::COMPANY_EMAIL) ? 'email' : 'text'
                        ])
                    </div>
                @endif
            @endforeach
            <div class="col-md-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
            </div>
        </form>
    </div>
@endsection
@push('pageCss')

@endpush
@push('pageJs')

@endpush
