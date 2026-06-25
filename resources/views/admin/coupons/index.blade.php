@extends('layouts.admin')
@section('title', 'Coupons')
@section('content')

<div class="page-content">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Coupon Codes</h5>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Add Coupon
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Discount</th>
                        <th>Applies To</th>
                        <th>Usage</th>
                        <th>Valid Dates</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                    <tr>
                        <td><span class="badge bg-primary">{{ $coupon->code }}</span></td>
                        <td>
                            @if($coupon->discount_type == 'percentage')
                                {{ $coupon->discount_value }}% OFF
                            @else
                                ₹{{ number_format($coupon->discount_value, 0) }} OFF
                            @endif
                            @if($coupon->min_purchase > 0)
                                <br><small class="text-muted">Min ₹{{ number_format($coupon->min_purchase, 0) }}</small>
                            @endif
                        </td>
                        <td>
                            @if($coupon->applies_to == 'subscription')
                                <span class="badge bg-warning">Subscription</span>
                                @if($coupon->plan_id) <small>{{ $coupon->plan->name ?? '' }}</small> @endif
                            @elseif($coupon->applies_to == 'course')
                                <span class="badge bg-info">Course</span>
                            @else
                                <span class="badge bg-secondary">All</span>
                            @endif
                        </td>
                        <td>{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                        <td class="small">
                            @if($coupon->valid_from) From: {{ $coupon->valid_from->format('d M Y') }}<br>@endif
                            @if($coupon->valid_to) To: {{ $coupon->valid_to->format('d M Y') }}@endif
                        </td>
                        <td>
                            @if($coupon->is_active && !$coupon->isExpired())
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            <a href="{{ route('admin.coupons.toggle', $coupon->id) }}" class="btn btn-sm btn-outline-warning"><i class="fas {{ $coupon->is_active ? 'fa-ban' : 'fa-check' }}"></i></a>
                            <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger btn-confirm-delete" data-msg="Delete this coupon?"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No coupons found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $coupons->links() }}</div>
    </div>
</div>

@endsection