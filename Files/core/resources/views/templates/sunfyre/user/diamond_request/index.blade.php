@extends('Template::layouts.master')
@section('content')
    <section class="transection-section">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="d-flex justify-content-between flex-wrap gap-3 my-3">
                    <button type="button" class="btn btn--gradient" data-bs-toggle="modal" data-bs-target="#diamondRequestModal">
                        <span class="flex-align gap-2">
                            @lang('Request :currency', ['currency' => gs('cur_text')]) <span class="icon"><i class="fas fa-plus"></i></span>
                        </span>
                    </button>
                    <form class="search-form">
                        <div class="form-group mb-0 flex-fill">
                            <div class="input-group">
                                <input type="text" class="form-control form--control" name="search"
                                       value="{{ request()->search }}" placeholder="@lang('Search by TRX')">
                                <button class="input-group-text" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="latest-transection">
                    <div class="transection-table-scroller">
                        <table class="transection-table table table--responsive--xl">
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
                        <div class="mt-4">
                            {{ paginateLinks($requests) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="diamondRequestModal" class="modal custom--modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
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
                                <span class="input-group-text">{{ gs('cur_sym') }}</span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn--base w-100">
                            <span>@lang('Submit Request')</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div id="detailModal" class="modal custom--modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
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
