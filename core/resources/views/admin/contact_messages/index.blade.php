@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Date')</th>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Email')</th>
                                    <th>@lang('Subject')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($messages as $item)
                                    <tr>
                                        <td>{{ showDateTime($item->created_at) }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td><a href="mailto:{{ $item->email }}">{{ $item->email }}</a></td>
                                        <td>{{ strLimit($item->subject, 40) }}</td>
                                        <td>
                                            <a href="{{ route('admin.contact.messages.show', $item->id) }}"
                                               class="btn btn-sm btn-outline--primary">
                                                <i class="las la-eye"></i> @lang('View')
                                            </a>
                                            <button type="button"
                                               class="btn btn-sm btn-outline--danger confirmationBtn"
                                               data-question="@lang('Are you sure to delete this message?')"
                                               data-action="{{ route('admin.contact.messages.destroy', $item->id) }}">
                                                <i class="las la-trash"></i> @lang('Remove')
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($messages->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($messages) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection
