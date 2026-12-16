@extends('admin.layouts.app')

@section('content')
<style>
    .qt-ref { font-weight: 600; color: #007bff; }
    .qt-ref:hover { text-decoration: underline; }
    .qt-total { font-variant-numeric: tabular-nums; font-weight: 600; white-space: nowrap; }
    .qt-customer { font-weight: 500; }
    .qt-actions .btn { margin: 2px 2px; }
    .qt-empty { padding: 48px 16px; text-align: center; color: #6c757d; }
    .qt-empty i { font-size: 42px; color: #ced4da; display: block; margin-bottom: 12px; }
    .qt-table thead th {
        border-top: 0;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #6c757d;
        background: #f8f9fa;
        white-space: nowrap;
    }
    .qt-table td { vertical-align: middle; }
    .qt-pagination { margin: 0; }
</style>

<div class="container-fluid py-3">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-primary shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <div class="mb-2 mb-md-0">
                <h3 class="card-title mb-0">Quotations</h3>
                <small class="text-muted m-1">
                    {{ $quotations->total() }} {{ \Illuminate\Support\Str::plural('quotation', $quotations->total()) }} in total
                </small>
            </div>

            <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> New Quotation
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover qt-table mb-0">
                    <thead>
                        <tr>
                            <th class="pl-3">Ref No.</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th class="text-right">Total (INR)</th>
                            <th class="text-right pr-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($quotations as $quotation)
                            <tr>
                                <td class="pl-3">
                                    <a href="{{ route('admin.quotations.show', $quotation) }}" class="qt-ref">
                                        {{ $quotation->ref_no }}
                                    </a>
                                </td>
                                <td class="text-nowrap">
                                    <i class="far fa-calendar-alt text-muted mr-1"></i>
                                    {{ $quotation->quotation_date->format('d M Y') }}
                                </td>
                                <td class="qt-customer">{{ $quotation->customer_name }}</td>
                                <td class="text-right qt-total">
                                    {{ \App\Models\Quotation::inr($quotation->grand_total) }}
                                </td>
                                <td class="text-right pr-3 qt-actions text-nowrap">
                                    <a href="{{ route('admin.quotations.show', $quotation) }}"
                                       class="btn btn-outline-info btn-sm" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.quotations.edit', $quotation) }}"
                                       class="btn btn-outline-primary btn-sm" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="{{ route('admin.quotations.show', ['quotation' => $quotation, 'download' => 1]) }}"
                                       class="btn btn-outline-secondary btn-sm" title="Download PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.quotations.destroy', $quotation) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm"
                                                title="Delete"
                                                onclick="return confirm('Delete this quotation?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="qt-empty">
                                        <i class="fas fa-file-invoice"></i>
                                        <div class="font-weight-bold text-dark mb-1">No quotations yet</div>
                                        <div class="small mb-3">Create your first quotation to get started.</div>
                                        <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-1"></i> New Quotation
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($quotations->hasPages())
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center">
                <small class="text-muted mb-2 mb-md-0">
                    Showing {{ $quotations->firstItem() }} to {{ $quotations->lastItem() }}
                    of {{ $quotations->total() }}
                </small>
                <div class="qt-pagination">
                    {{ $quotations->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection