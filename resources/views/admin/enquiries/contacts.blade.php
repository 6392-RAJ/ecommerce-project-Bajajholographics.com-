@extends('admin.layouts.app')

@section('title', 'Contact Enquiries')

@section('content')

<style>
    .enq-page .enq-summary {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        font-size: .875rem;
    }
    .enq-page .enq-summary > * + * { margin-left: .5rem; }

    .enq-page .enq-badge {
        display: inline-block;
        padding: .25em .65em;
        border-radius: 999px;
        font-size: .75rem;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
    }
    .enq-page .enq-badge-new       { background: #e7f1ff; color: #0b5ed7; }
    .enq-page .enq-badge-contacted { background: #fff3cd; color: #7a5d00; }
    .enq-page .enq-badge-closed    { background: #d1e7dd; color: #0f5132; }
    .enq-page .enq-badge-total     { background: #6c757d; color: #fff; }

    .enq-page .enq-table { font-size: .875rem; }
    .enq-page .enq-table th { white-space: nowrap; }
    .enq-page .enq-table td { vertical-align: middle; }
    .enq-page .enq-table .enq-message {
        min-width: 220px;
        max-width: 320px;
        white-space: normal;
        word-break: break-word;
    }
    .enq-page .enq-table .enq-contact a { display: block; }
    .enq-page .enq-table .enq-type {
        display: inline-block;
        padding: .2em .55em;
        border-radius: .25rem;
        background: #0d6efd;
        color: #fff;
        font-size: .75rem;
        white-space: nowrap;
    }
</style>

<div class="enq-page container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h3 class="mb-2 mb-md-0">Contact Enquiries</h3>

        <div class="enq-summary">
            <span class="enq-badge enq-badge-new">{{ $counts->get('new', 0) }} new</span>
            <span class="enq-badge enq-badge-contacted">{{ $counts->get('contacted', 0) }} contacted</span>
            <span class="enq-badge enq-badge-closed">{{ $counts->get('closed', 0) }} closed</span>
        </div>
    </div>

    @if($contacts->isEmpty())
        <div class="alert alert-info mb-0">No enquiries found.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover enq-table mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Received</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Company</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                     @php $i = 1; @endphp
                    @foreach($contacts as $enquiry)
                   
                        @php
                        
                            $status = $enquiry->status ?? 'new';
                            $badge  = 'enq-badge-' . $status;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>

                            <td class="text-nowrap">
                                {{ \Carbon\Carbon::parse($enquiry->created_at)->format('d M Y') }}<br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($enquiry->created_at)->format('h:i A') }}</small>
                            </td>

                            <td>{{ $enquiry->name }}</td>

                            <td class="enq-contact">
                                <a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>
                                <a href="tel:{{ $enquiry->phone }}" class="text-muted">{{ $enquiry->phone }}</a>
                            </td>

                            <td>{{ $enquiry->company ?: '—' }}</td>

                            <td>
                                @if($enquiry->enquiry_type)
                                    <span class="enq-type">{{ $enquiry->enquiry_type }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="enq-badge {{ $badge }}">{{ ucfirst($status) }}</span>
                            </td>

                           <td class="enq-message">
                                @php
                                    $msg    = $enquiry->message ?? '';
                                    $isLong = \Illuminate\Support\Str::wordCount($msg) > 20;
                                    $short  = \Illuminate\Support\Str::words($msg, 20, '');
                                @endphp
                            
                                @if($isLong)
                                    <div class="enq-msg-short">
                                        {!! nl2br(e(rtrim($short))) !!}...
                                        <a href="#" class="text-primary small ml-1"
                                           onclick="event.preventDefault(); this.closest('.enq-message').querySelectorAll('.enq-msg-short, .enq-msg-full').forEach(function(el){ el.classList.toggle('d-none'); });">
                                            Read more
                                        </a>
                                    </div>
                            
                                    <div class="enq-msg-full d-none">
                                        {!! nl2br(e($msg)) !!}
                                        <a href="#" class="text-primary small ml-1"
                                           onclick="event.preventDefault(); this.closest('.enq-message').querySelectorAll('.enq-msg-short, .enq-msg-full').forEach(function(el){ el.classList.toggle('d-none'); });">
                                            Show less
                                        </a>
                                    </div>
                                @else
                                    {!! nl2br(e($msg)) !!}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
         <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
            <small class="text-muted mb-2 mb-md-0">
                Showing {{ $contacts->firstItem() }} to {{ $contacts->lastItem() }} of {{ $contacts->total() }} enquiries
            </small>

            {{ $contacts->links() }}
        </div>
    @endif

</div>
@push('scripts')
<script>
    document.addEventListener('click', function (e) {
        const toggle = e.target.closest('.enq-toggle');
        if (!toggle) return;
        e.preventDefault();
        toggle.closest('.enq-message')
              .querySelectorAll('.enq-msg-short, .enq-msg-full')
              .forEach(el => el.classList.toggle('d-none'));
    });
</script>
@endpush
@endsection 