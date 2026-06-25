@extends('layouts.admin')
@section('title', 'Create Coupon')
@section('content')

<div class="page-content">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Create New Coupon</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Coupon Code *</label>
                        <input type="text" name="code" class="form-control" placeholder="e.g., SAVE20" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Coupon Name (Optional)</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., Diwali Sale">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Discount Type *</label>
                        <select name="discount_type" class="form-select" required>
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount (₹)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Discount Value *</label>
                        <input type="number" name="discount_value" class="form-control" step="0.01" placeholder="e.g., 20" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Minimum Purchase (₹)</label>
                        <input type="number" name="min_purchase" class="form-control" step="0.01" placeholder="0 = No minimum">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Maximum Discount (₹)</label>
                        <input type="number" name="max_discount" class="form-control" step="0.01" placeholder="Only for percentage">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">Applies To *</label>
                        <select name="applies_to" class="form-select" id="appliesTo" required>
                            <option value="all">All</option>
                            <option value="subscription">Subscription Only</option>
                            <option value="course">Course Only</option>
                        </select>
                    </div>
                    <div class="col-md-4" id="planSelect">
                        <label class="form-label">Specific Plan</label>
                        <select name="plan_id" class="form-select">
                            <option value="">All Plans</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4" id="courseSelect" style="display:none">
                        <label class="form-label">Specific Course</label>
                        <select name="course_id" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Usage Limit (Total)</label>
                        <input type="number" name="usage_limit" class="form-control" placeholder="Empty = Unlimited">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Per User Limit</label>
                        <input type="number" name="per_user_limit" class="form-control" value="1" placeholder="1">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Valid From</label>
                        <input type="date" name="valid_from" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Valid To</label>
                        <input type="date" name="valid_to" class="form-control">
                    </div>
                    
                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Create Coupon</button>
                        <a href="{{ route('admin.coupons.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('appliesTo').addEventListener('change', function() {
        if (this.value === 'subscription') {
            document.getElementById('planSelect').style.display = 'block';
            document.getElementById('courseSelect').style.display = 'none';
        } else if (this.value === 'course') {
            document.getElementById('planSelect').style.display = 'none';
            document.getElementById('courseSelect').style.display = 'block';
        } else {
            document.getElementById('planSelect').style.display = 'none';
            document.getElementById('courseSelect').style.display = 'none';
        }
    });
</script>

@endsection