@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">{{ $message->subject }}</h5>
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item px-0"><strong>@lang('Name') :</strong> {{ $message->name }}</li>
                        <li class="list-group-item px-0"><strong>@lang('Email') :</strong>
                            <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                        </li>
                        <li class="list-group-item px-0"><strong>@lang('Date') :</strong> {{ showDateTime($message->created_at) }}</li>
                    </ul>
                    <p class="mb-0" style="white-space: pre-wrap;">{{ $message->message }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.contact.messages.index') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-list"></i> @lang('All Messages')
    </a>
@endpush
