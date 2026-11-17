@extends('layouts.app')

@section('title', 'Attendance')
@section('page-header', true)
@section('page-title', 'Attendance')
@section('page-subtitle', 'Your daily check-in/out, late marks, work mode and leave requests.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Attendance</li>
@endsection

@section('page-actions')
    <div class="d-flex flex-wrap gap-2">
        @if (! $today)
            <form method="POST" action="{{ route('attendance.check-in') }}" data-attendance-geo>
                @csrf
                <input type="hidden" name="latitude"><input type="hidden" name="longitude">
                <button class="btn btn-success btn-sm"><i class="bi bi-box-arrow-in-right"></i> Check in</button>
            </form>
        @elseif (! $today->check_out_at)
            <form method="POST" action="{{ route('attendance.check-out') }}" data-attendance-geo>
                @csrf
                <input type="hidden" name="latitude"><input type="hidden" name="longitude">
                <button class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-right"></i> Check out</button>
            </form>
        @else
            <span class="lp-badge bg-success-subtle text-success bg-opacity-10 align-self-center">
                <i class="bi bi-check2-circle"></i> Day complete · {{ $today->workedHours() ?? '—' }}
            </span>
        @endif
        <a href="{{ route('attendance.export', request()->query()) }}" class="btn btn-light btn-sm"><i class="bi bi-file-earmark-excel"></i> Export</a>
    </div>
@endsection

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><x-stat-card label="Present days" :value="number_format($summary['present'] ?? 0)" icon="bi-calendar-check" tone="green" /></div>
        <div class="col-6 col-lg-3"><x-stat-card label="Late marks" :value="number_format($summary['late'] ?? 0)" icon="bi-clock-history" tone="orange" /></div>
        <div class="col-6 col-lg-3"><x-stat-card label="Absent" :value="number_format($summary['absent'] ?? 0)" icon="bi-calendar-x" tone="red" /></div>
        <div class="col-6 col-lg-3"><x-stat-card label="Avg hours / day" :value="number_format($summary['average_hours'] ?? 0, 1).' h'" icon="bi-hourglass-split" tone="primary" /></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <x-card :padding="false">
                <div class="lp-card__header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="lp-tone-primary rounded-3 d-grid" style="width:34px;height:34px;place-items:center"><i class="bi bi-calendar3"></i></span>
                        <div>
                            <h2 class="lp-card__title">My attendance register</h2>
                            <div class="text-muted" style="font-size:.78rem">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}</div>
                        </div>
                    </div>
                </div>

                <div class="p-3 pb-0">
                    <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-end">
                        <div class="col-md-3"><label class="form-label" for="month">Month</label><input type="month" class="form-control" id="month" name="month" value="{{ $month }}"></div>
                        <div class="col-md-3">
                            <label class="form-label" for="status">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All statuses</option>
                                @foreach (['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent', 'half_day' => 'Half day', 'leave' => 'Leave'] as $value => $label)
                                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>

                <div id="attendance-table-body" class="mt-3">
                    @include('attendance.partials.table', ['items' => $records])
                </div>
            </x-card>
        </div>

        <div class="col-lg-4">
            <x-card title="Leave requests" icon="bi-airplane">
                <x-slot:actions>
                    @canPermission('attendance.requests')
                        <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#leave-modal">
                            <i class="bi bi-plus-lg"></i> Request
                        </button>
                    @endcanPermission
                </x-slot:actions>

                @forelse ($leaves as $leave)
                    <div class="lp-kv">
                        <span class="lp-kv__label">
                            {{ $leave->employee?->user?->name }}<br>
                            <span style="font-size:.72rem">{{ \App\Support\Format::date($leave->from_date) }} → {{ \App\Support\Format::date($leave->to_date) }}</span>
                        </span>
                        <span class="lp-kv__value"><x-status-badge :status="$leave->status" /></span>
                    </div>
                @empty
                    <x-empty-state icon="bi-airplane" title="No leave requests" message="Applied leaves and their approvals show up here." />
                @endforelse
            </x-card>
        </div>
    </div>

    @canPermission('attendance.requests')
        <x-modal id="leave-modal" title="Request leave" :action="route('attendance.leave.request')" submit-label="Submit request">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="leave_employee_name">Employee</label>
                    <input type="text" class="form-control" id="leave_employee_name" value="{{ auth()->user()->name }}" readonly>
                </div>
                <div class="col-md-6">
                    <x-select name="leave_type" label="Leave type" required
                              :options="['casual' => 'Casual', 'sick' => 'Sick', 'earned' => 'Earned', 'unpaid' => 'Unpaid', 'compensatory' => 'Compensatory']" />
                </div>
                <div class="col-md-6"><x-input name="from_date" label="From" type="date" required :value="now()->toDateString()" /></div>
                <div class="col-md-6"><x-input name="to_date" label="To" type="date" required :value="now()->toDateString()" /></div>
                <div class="col-12"><x-textarea name="reason" label="Reason" rows="2" required /></div>
            </div>
        </x-modal>
    @endcanPermission
@endsection

@push('scripts')
<script type="module">
    LoanPro.bindTableFilters({ url: '{{ route('attendance.index') }}', container: '#attendance-table-body', form: 'form[method="GET"]' });
</script>
@endpush
