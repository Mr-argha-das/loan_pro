@extends('layouts.app')
@section('title', 'Upcoming Insurance Renewals')
@section('page-header', true)
@section('page-title', 'Upcoming Insurance Renewals')
@section('page-subtitle', 'Policies due for renewal within the selected period.')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('insurance.index') }}">Insurance</a></li><li class="breadcrumb-item active">Renewals</li>@endsection
@section('content')
<x-card :padding="false">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center"><span class="fw-semibold">Next {{ $days }} days</span><a href="{{ route('insurance.renewals', ['days' => 10]) }}" class="btn btn-sm btn-light">Next 10 days</a></div>
    <div class="table-responsive"><table class="lp-table"><thead><tr><th>Customer</th><th>Policy</th><th>Plan</th><th>Insurer</th><th>Renewal date</th><th>Mobile</th><th>Email</th><th>Action</th></tr></thead><tbody>
    @forelse($renewals as $renewal)<tr><td class="fw-semibold">{{ $renewal->customer?->name ?? '—' }}</td><td>{{ $renewal->policy_number ?? $renewal->application_code }}</td><td>{{ $renewal->plan?->name ?? '—' }}</td><td>{{ $renewal->insurer?->name ?? '—' }}</td><td><x-status-badge status="warning" :label="$renewal->renewal_date?->format('d M Y')" /></td><td>{{ $renewal->customer?->mobile ?? '—' }}</td><td>{{ $renewal->customer?->email ?? '—' }}</td><td><a href="{{ route('insurance.show', $renewal) }}" class="btn btn-sm btn-light">View</a></td></tr>@empty<tr><td colspan="8"><x-empty-state icon="bi-shield-check" title="No upcoming renewals" message="No policy renewals are due in this period." /></td></tr>@endforelse
    </tbody></table></div>
</x-card>
@include('partials.pagination-bar', ['items' => $renewals])
@endsection
