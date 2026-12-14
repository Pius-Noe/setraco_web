@extends('admin.layouts.app')

@section('panel')
    @if(@json_decode($general->system_info)->version > systemDetails()['version'])
    <div class="row">
        <div class="col-md-12">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">
                    <h3 class="card-title"> @lang('New Version Available') <button class="btn btn--dark float-end">@lang('Version') {{json_decode($general->system_info)->version}}</button> </h3>
                </div>
                <div class="card-body">
                    <h5 class="card-title text-dark">@lang('What is the Update ?')</h5>
                    <p><pre  class="f-size--24">{{json_decode($general->system_info)->details}}</pre></p>
                </div>
            </div>
        </div>
    </div>
    @endif
    @if(@json_decode($general->system_info)->message)
    <div class="row">
        @foreach(json_decode($general->system_info)->message as $msg)
            <div class="col-md-12">
                <div class="alert border border--primary" role="alert">
                    <div class="alert__icon bg--primary"><i class="far fa-bell"></i></div>
                    <p class="alert__message">@php echo $msg; @endphp</p>
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            </div>
        @endforeach
    </div>
    @endif

    <div class="row gy-4">
        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--primary has-link overflow-hidden box--shadow2">
                <a href="{{ route('admin.contact.messages.index') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-envelope f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Contact Messages')</span>
                            <h2 class="text-white">{{ $widget['contact_messages'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--success has-link box--shadow2">
                <a href="{{ route('admin.frontend.sections', 'blog') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-newspaper f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Activities')</span>
                            <h2 class="text-white">{{ $widget['activities'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--info has-link box--shadow2">
                <a href="{{ route('admin.frontend.manage.pages') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-file-alt f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Pages')</span>
                            <h2 class="text-white">{{ $widget['pages'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-sm-6">
            <div class="card bg--dark has-link box--shadow2">
                <a href="{{ route('admin.password') }}" class="item-link"></a>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-4">
                            <i class="las la-key f-size--56"></i>
                        </div>
                        <div class="col-8 text-end">
                            <span class="text-white text--small">@lang('Password')</span>
                            <h2 class="text-white f-size--18">@lang('Change')</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">@lang('Content shortcuts')</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.frontend.sections', 'banner') }}" class="btn btn-outline--primary btn-sm">Banner</a>
                        <a href="{{ route('admin.frontend.sections', 'footer') }}" class="btn btn-outline--primary btn-sm">Footer</a>
                        <a href="{{ route('admin.frontend.sections', 'contact_us') }}" class="btn btn-outline--primary btn-sm">Contact</a>
                        <a href="{{ route('admin.frontend.sections', 'blog') }}" class="btn btn-outline--primary btn-sm">@lang('Activities')</a>
                        <a href="{{ route('admin.contact.messages.index') }}" class="btn btn-outline--success btn-sm">@lang('Contact Messages')</a>
                    </div>
                    <p class="text-muted mt-3 mb-0">@lang('Local demo admin password must be changed before production (Profile → Password).')</p>
                </div>
            </div>
        </div>
    </div>
@endsection
