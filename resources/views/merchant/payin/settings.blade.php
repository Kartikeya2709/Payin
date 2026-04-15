@extends('merchant.layout')

@section('title', 'Payment Settings')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Payment Settings</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('merchant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('merchant.payin.index') }}">Pay-in</a></li>
                        <li class="breadcrumb-item active">Settings</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ri-check-circle-line me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('merchant.payin.settings.update') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">URL Configuration</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Success URL</label>
                                    <input type="url" name="success_url" class="form-control @error('success_url') is-invalid @enderror" 
                                           value="{{ old('success_url', $merchant->success_url) }}" 
                                           placeholder="https://yoursite.com/success">
                                    @error('success_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">URL where customers will be redirected after successful payment</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Failure URL</label>
                                    <input type="url" name="failure_url" class="form-control @error('failure_url') is-invalid @enderror" 
                                           value="{{ old('failure_url', $merchant->failure_url) }}" 
                                           placeholder="https://yoursite.com/failure">
                                    @error('failure_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">URL where customers will be redirected after failed payment</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Webhook URL</label>
                            <input type="url" name="webhook_url" class="form-control @error('webhook_url') is-invalid @enderror" 
                                   value="{{ old('webhook_url', $merchant->webhook_url) }}" 
                                   placeholder="https://yoursite.com/webhook">
                            @error('webhook_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">URL where payment notifications will be sent</small>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Checkout Configuration</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Checkout Theme</label>
                                    <select name="checkout_theme" class="form-select @error('checkout_theme') is-invalid @enderror">
                                        <option value="default" {{ old('checkout_theme', $merchant->checkout_theme) == 'default' ? 'selected' : '' }}>Default</option>
                                        <option value="dark" {{ old('checkout_theme', $merchant->checkout_theme) == 'dark' ? 'selected' : '' }}>Dark</option>
                                        <option value="minimal" {{ old('checkout_theme', $merchant->checkout_theme) == 'minimal' ? 'selected' : '' }}>Minimal</option>
                                    </select>
                                    @error('checkout_theme')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Redirect Delay (seconds)</label>
                                    <input type="number" name="redirect_delay" class="form-control @error('redirect_delay') is-invalid @enderror" 
                                           value="{{ old('redirect_delay', $merchant->redirect_delay ?? 5) }}" 
                                           min="0" max="60">
                                    @error('redirect_delay')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Delay before auto-redirect after payment completion</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="auto_redirect" value="1" class="form-check-input" id="autoRedirect"
                                       {{ old('auto_redirect', $merchant->auto_redirect) ? 'checked' : '' }}>
                                <label class="form-check-label" for="autoRedirect">
                                    Enable Auto Redirect
                                </label>
                                <small class="text-muted d-block">Automatically redirect customers after payment completion</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">API Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Merchant ID</label>
                            <div class="input-group">
                                <input type="text" class="form-control" value="{{ $merchant->merchant_id }}" readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard(this)">
                                    <i class="ri-file-copy-line"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">API Key</label>
                            <div class="input-group">
                                <input type="password" class="form-control" value="{{ $merchant->api_key }}" readonly id="apiKey">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleApiKey()">
                                    <i class="ri-eye-line" id="eyeIcon"></i>
                                </button>
                                <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard(this)">
                                    <i class="ri-file-copy-line"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="ri-shield-keyhole-line me-2"></i>
                            <strong>Security Note:</strong> Keep your API credentials secure and never share them publicly.
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Quick Actions</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('merchant.payin.checkout') }}" class="btn btn-outline-primary">
                                <i class="ri-eye-line me-1"></i> Preview Checkout
                            </a>
                            <a href="{{ route('merchant.payin.custom-page') }}" class="btn btn-outline-info">
                                <i class="ri-palette-line me-1"></i> Customize Page
                            </a>
                            <a href="#" class="btn btn-outline-secondary">
                                <i class="ri-book-open-line me-1"></i> API Documentation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line me-1"></i> Save Settings
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function copyToClipboard(button) {
    const input = button.parentElement.querySelector('input');
    const tempInput = document.createElement('input');
    tempInput.value = input.value;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);
    
    const originalIcon = button.innerHTML;
    button.innerHTML = '<i class="ri-check-line"></i>';
    button.classList.add('btn-success');
    button.classList.remove('btn-outline-secondary');
    
    setTimeout(() => {
        button.innerHTML = originalIcon;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-secondary');
    }, 2000);
}

function toggleApiKey() {
    const apiKeyInput = document.getElementById('apiKey');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (apiKeyInput.type === 'password') {
        apiKeyInput.type = 'text';
        eyeIcon.className = 'ri-eye-off-line';
    } else {
        apiKeyInput.type = 'password';
        eyeIcon.className = 'ri-eye-line';
    }
}
</script>
@endsection
