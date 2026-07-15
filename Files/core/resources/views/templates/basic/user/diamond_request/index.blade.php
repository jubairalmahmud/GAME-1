@extends('Template::layouts.master')
@section('content')
    <div class="pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">

                    <div class="d-flex flex-wrap justify-content-between gap-3 my-3">
                        <button type="button" class="cmn-btn btn-sm" data-bs-toggle="modal" data-bs-target="#diamondRequestModal">
                            @lang('Request :currency', ['currency' => gs('cur_text')]) <span class="icon"><i class="fas fa-plus"></i></span>
                        </button>

                        <form class=" flex-fill">
                            <div class="table--form ms-auto">
                                <div class="input-group">
                                    <input class="form-control" name="search" type="text"
                                           value="{{ request()->search }}" placeholder="@lang('Search by Transaction No')">
                                    <button class="input-group-text bg-base text-white">
                                        <i class="las la-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="table--responsive">
                                <table class="style--two table">
                                    <thead>
                                        <tr>
                                            <th>@lang('Transaction No')</th>
                                            <th>@lang('Amount')</th>
                                            <th>@lang('Status')</th>
                                            <th>@lang('Requested At')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($requests as $requestItem)
                                            <tr>
                                                <td>{{ $requestItem->trx }}</td>
                                                <td>{{ showAmount($requestItem->amount) }}</td>
                                                <td>
                                                    <div>
                                                        @php echo $requestItem->statusBadge; @endphp
                                                        @if ($requestItem->status == Status::DIAMOND_REJECTED)
                                                            <button class="btn btn--danger btn--xsm detailBtn" data-rejection="{{ $requestItem->rejection_reason }}" type="button"><i class="las la-info"></i></button>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>{{ showDateTime($requestItem->created_at) }}<br>{{ diffForHumans($requestItem->created_at) }}</td>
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
                            <div class="card-footer">
                                {{ paginateLinks($requests) }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="diamondRequestModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content section--bg">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Request :currency', ['currency' => gs('cur_text')])</h5>
                    <span type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <div class="modal-body">
                    <form action="{{ route('user.diamond.request.store') }}" method="POST" class="no-submit-loader">
                        @csrf
                        <div class="form-group">
                            <label class="form--label">@lang(':currency Amount', ['currency' => gs('cur_text')])</label>
                            <div class="input-group">
                                <input type="number" step="any" min="0" class="form--control form-control" name="amount"
                                       value="{{ old('amount') }}" required>
                                <span class="input-group-text">{{ gs('cur_text') }}</span>
                            </div>
                        </div>
                        <button type="submit" class="cmn-btn w-100">@lang('Submit Request')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div id="detailModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content section--bg">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Details')</h5>
                    <span type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <div class="modal-body">
                    <div class="feedback"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.detailBtn').on('click', function() {
                var modal = $('#detailModal');
                var rejection = $(this).data('rejection');
                modal.find('.feedback').html(rejection);
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
