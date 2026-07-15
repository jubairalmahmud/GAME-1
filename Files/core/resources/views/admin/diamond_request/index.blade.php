@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light">
                            <thead>
                                <tr>
                                    <th>@lang('User')</th>
                                    <th>@lang('Trx No')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Requested At')</th>
                                    @if (request()->routeIs('admin.diamond.request.pending'))
                                        <th>@lang('Action')</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $requestItem)
                                    <tr>

                                        <td>
                                            <span class="fw-bold">{{ $requestItem?->user?->fullname }}</span>
                                            <br>
                                            <span class="small">
                                                <a
                                                   href="{{ route('admin.users.detail', $requestItem->user_id) }}"><span>@</span>{{ $requestItem?->user?->username }}</a>
                                            </span>
                                        </td>
                                        <td>{{ $requestItem->trx }}</td>
                                        <td>{{ showAmount($requestItem->amount) }}</td>
                                        <td>@php echo $requestItem->statusBadge; @endphp</td>
                                        <td>{{ showDateTime($requestItem->created_at) }}<br>{{ diffForHumans($requestItem->created_at) }}</td>
                                        @if (request()->routeIs('admin.diamond.request.pending'))
                                            <td>
                                                <div class="button--group">
                                                    <button type="button" class="btn btn-sm btn-outline--success confirmationBtn"
                                                            data-question="@lang('Are you sure to approve this request?')"
                                                            data-action="{{ route('admin.diamond.request.approve', $requestItem->id) }}">
                                                        <i class="las la-check-circle"></i> @lang('Approve')
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline--danger rejectBtn"
                                                            data-action="{{ route('admin.diamond.request.reject', $requestItem->id) }}"
                                                            data-trx="{{ $requestItem->trx }}">
                                                        <i class="las la-times-circle"></i> @lang('Reject')
                                                    </button>
                                                </div>
                                            </td>
                                        @endif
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
                @if ($requests->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($requests) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div id="rejectModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Reject Diamond Request')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="" method="POST" id="rejectForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Rejection Reason')</label>
                            <textarea class="form-control" name="reason" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary h-45 w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form placeholder="TRX / User..." />
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.rejectBtn').on('click', function() {
                const action = $(this).data('action');
                $('#rejectForm').attr('action', action);
                $('#rejectModal').modal('show');
            });
        })(jQuery);
    </script>
@endpush
