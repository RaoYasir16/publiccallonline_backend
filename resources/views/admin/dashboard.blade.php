@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="card-title mb-0 text-uppercase">
                            <span class="text-muted">Hello</span>
                            {{ \Illuminate\Support\Facades\Auth::user()->name }} !
                        </h5>
                        <small class="text-muted">
                            <script>
                                let date = new Date();
                                let options = {weekday: 'long', month: 'short', day: 'numeric', year: 'numeric'};
                                let formattedDate = date.toLocaleDateString('en-US', options);
                                document.write(formattedDate);
                            </script>
                        </small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row gy-3">
                        @foreach($counters as $key => $value)
                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="card h-100 text-center bg-label-primary">
                                <div class="card-header pb-3">
                                    <h5 class="card-title mb-0 text-uppercase">{{ $key }}</h5>
                                </div>
                                <div class="card-body pb-0">
                                    <h1 class="">{{ $value }}</h1>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
