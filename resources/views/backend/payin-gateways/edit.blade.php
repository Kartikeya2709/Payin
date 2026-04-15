@extends('backend.layout.app')

@section('title', 'Edit Pay-in Gateway')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Edit Pay-in Gateway</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('backend.payin.gateways.index') }}">Pay-in Gateways</a></li>
                        <li class="breadcrumb-item active">Edit Gateway</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-1">Edit Gateway Details</h4>
                        <p class="card-title-desc mb-0">Update the gateway information below</p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete()">
                            <i class="ri-delete-bin-line me-1"></i>Delete Gateway
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form id="updateForm" action="{{ route('backend.payin.gateways.update', $gateway) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Hidden fields to ensure values are sent even when checkboxes are unchecked -->
                        <input type="hidden" name="is_active" id="is_active_hidden" value="0">
                        <input type="hidden" name="is_default" id="is_default_hidden" value="{{ old('is_default', $gateway->is_default) ? '1' : '0' }}"> 
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Gateway Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $gateway->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Gateway Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="code" value="{{ old('code', $gateway->code) }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Gateway Type <span class="text-danger">*</span></label>
                                    <select class="form-select" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="bank" {{ old('type', $gateway->type) == 'bank' ? 'selected' : '' }}>Bank</option>
                                        <option value="upi" {{ old('type', $gateway->type) == 'upi' ? 'selected' : '' }}>UPI</option>
                                        <option value="wallet" {{ old('type', $gateway->type) == 'wallet' ? 'selected' : '' }}>Wallet</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">API Endpoint <span class="text-danger">*</span></label>
                                    <input type="url" class="form-control" name="api_endpoint" value="{{ old('api_endpoint', $gateway->api_endpoint) }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Client ID <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="client_id" value="{{ old('client_id', $gateway->client_id) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Client Secret</label>
                                    <input type="text" class="form-control" name="client_secret" value="{{ old('client_secret', $gateway->client_secret) }}" placeholder="Leave blank to keep current">
                                    <small class="text-muted">Only enter if you want to change the secret</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Minimum Amount (₹) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="min_amount" step="0.01" min="0" value="{{ old('min_amount', $gateway->min_amount) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Maximum Amount (₹) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="max_amount" step="0.01" min="0" value="{{ old('max_amount', $gateway->max_amount) }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_active_checkbox" name="is_active" value="1" {{ old('is_active', $gateway->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active_checkbox">Active Gateway</label>
                                    </div>
                                    <small class="text-muted">Toggle to enable/disable this gateway</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_default_checkbox" name="is_default" value="1" {{ old('is_default', $gateway->is_default) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_default_checkbox">Set as Default Gateway</label>
                                    </div>
                                    <small class="text-muted">Only one gateway can be default at a time</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 d-flex justify-content-between">
                            <div>
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ri-save-line me-1"></i>Update Gateway
                                </button>
                                <a href="{{ route('backend.payin.gateways.index') }}" class="btn btn-light">
                                    <i class="ri-arrow-left-line me-1"></i>Cancel
                                </a>
                            </div>
                            <div>
                                <small class="text-muted">
                                    <i class="ri-information-line me-1"></i>
                                    Last updated: {{ $gateway->updated_at->format('M d, Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </form>

                    <!-- Hidden Delete Form -->
                    <form id="deleteForm" action="{{ route('backend.payin.gateways.destroy', $gateway) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="ri-delete-bin-line me-2"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="ri-error-warning-line text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="mb-3">Are you sure you want to delete this gateway?</h5>
                    <div class="alert alert-warning text-start">
                        <strong>Gateway Details:</strong><br>
                        <strong>Name:</strong> {{ $gateway->name }}<br>
                        <strong>Code:</strong> {{ $gateway->code }}<br>
                        <strong>Type:</strong> {{ ucfirst($gateway->type) }}
                    </div>
                    <p class="text-muted mb-0">
                        <strong>Warning:</strong> This action cannot be undone. All associated transactions and configurations will be affected.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="ri-close-line me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="executeDelete()">
                    <i class="ri-delete-bin-line me-1"></i>Yes, Delete Gateway
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form with proper checkbox handling
    const form = document.getElementById('updateForm');
    const activeCheckbox = document.getElementById('is_active_checkbox');
    const defaultCheckbox = document.getElementById('is_default_checkbox');
    const activeHidden = document.getElementById('is_active_hidden');
    const defaultHidden = document.getElementById('is_default_hidden');

    // Update hidden fields when checkboxes change
    function updateHiddenFields() {
        if (activeCheckbox) {
            activeHidden.value = activeCheckbox.checked ? '1' : '0';
        }
        if (defaultCheckbox) {
            defaultHidden.value = defaultCheckbox.checked ? '1' : '0';
        }
    }

    // Set initial values
    updateHiddenFields();

    // Add event listeners
    if (activeCheckbox) {
        activeCheckbox.addEventListener('change', updateHiddenFields);
    }
    if (defaultCheckbox) {
        defaultCheckbox.addEventListener('change', updateHiddenFields);
    }

    // Update hidden fields before form submission
    form.addEventListener('submit', function(e) {
        updateHiddenFields();
        return true;
    });

    // Form validation
    const form = document.getElementById('updateForm');
    const minAmount = document.querySelector('input[name="min_amount"]');
    const maxAmount = document.querySelector('input[name="max_amount"]');
    
    // Validate amount fields
    function validateAmounts() {
        const min = parseFloat(minAmount.value) || 0;
        const max = parseFloat(maxAmount.value) || 0;
        
        if (max > 0 && min > max) {
            maxAmount.setCustomValidity('Maximum amount must be greater than minimum amount');
            return false;
        } else {
            maxAmount.setCustomValidity('');
            return true;
        }
    }
    
    minAmount.addEventListener('input', validateAmounts);
    maxAmount.addEventListener('input', validateAmounts);
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        if (!validateAmounts()) {
            e.preventDefault();
            alert('Please check the amount fields. Maximum amount must be greater than minimum amount.');
            return false;
        }
    });
    
    // Default gateway confirmation
    if (defaultCheckbox) {
        defaultCheckbox.addEventListener('change', function() {
            if (this.checked) {
                if (!confirm('Setting this as default will unset any other default gateway. Continue?')) {
                    this.checked = false;
                    defaultHidden.value = '0';
                } else {
                    defaultHidden.value = '1';
                }
            } else {
                defaultHidden.value = '0';
            }
        });
    }
    
    // Active gateway warning
    if (activeCheckbox) {
        activeCheckbox.addEventListener('change', function() {
            if (!this.checked && {{ $gateway->is_default ? 'true' : 'false' }}) {
                if (!confirm('This is the default gateway. Deactivating it may affect payment processing. Continue?')) {
                    this.checked = true;
                    activeHidden.value = '1';
                } else {
                    activeHidden.value = '0';
                }
            } else {
                activeHidden.value = this.checked ? '1' : '0';
            }
        });
    }
});

// Delete confirmation functions
function confirmDelete() {
    if (confirm('Are you sure you want to delete this gateway? This action cannot be undone.')) {
        document.getElementById('deleteForm').submit();
    }
}

function executeDelete() {
    // Show loading state
    const deleteBtn = document.querySelector('#deleteModal .btn-danger');
    const originalText = deleteBtn.innerHTML;
    deleteBtn.innerHTML = '<i class="ri-loader-4-line me-1 spinner-border spinner-border-sm"></i>Deleting...';
    deleteBtn.disabled = true;
    
    // Submit the delete form
    document.getElementById('deleteForm').submit();
}

// Auto-hide alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        if (alert.classList.contains('alert-success')) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    });
}, 5000);
</script>
@endsection