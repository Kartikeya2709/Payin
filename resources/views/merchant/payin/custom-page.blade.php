@extends('merchant.layout')

@section('title', 'Customize Pay-in Page')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Customize Pay-in Page</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('merchant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('merchant.payin.index') }}">Pay-in</a></li>
                        <li class="breadcrumb-item active">Customize Page</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Customization Form -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Page Customization</h4>
                    <p class="card-title-desc">Customize the appearance of your Pay-in checkout page</p>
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

                    <form action="{{ route('merchant.payin.custom-page.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Business Information -->
                        <div class="mb-4">
                            <h5 class="mb-3">Business Information</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Business Name</label>
                                        <input type="text" class="form-control" name="business_name" 
                                               value="{{ old('business_name', $customPage->business_name ?? auth()->guard('merchant')->user()->business_name) }}" 
                                               placeholder="Your Business Name">
                                        <div class="form-text">This will be displayed on the checkout page</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Support Email</label>
                                        <input type="email" class="form-control" name="support_email" 
                                               value="{{ old('support_email', $customPage->support_email ?? auth()->guard('merchant')->user()->email) }}" 
                                               placeholder="support@yourbusiness.com">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Logo Upload -->
                        <div class="mb-4">
                            <h5 class="mb-3">Logo</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Upload Logo</label>
                                        <input type="file" class="form-control" name="logo" accept="image/*" onchange="previewLogo(this)">
                                        <div class="form-text">Recommended size: 200x200px, Max: 2MB</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Current Logo</label>
                                        <div class="border rounded p-3 text-center">
                                            @if($customPage && $customPage->logo_url)
                                                <img id="logoPreview" src="{{ $customPage->logo_url }}" alt="Logo" class="img-fluid" style="max-height: 100px;">
                                            @else
                                                <img id="logoPreview" src="#" alt="Logo Preview" class="img-fluid d-none" style="max-height: 100px;">
                                                <div id="logoPlaceholder" class="text-muted">
                                                    <i class="ri-image-line font-size-24 d-block mb-2"></i>
                                                    No logo uploaded
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Theme Customization -->
                        <div class="mb-4">
                            <h5 class="mb-3">Theme</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Primary Color</label>
                                        <div class="input-group">
                                            <input type="color" class="form-control form-control-color" name="theme_color" 
                                                   value="{{ old('theme_color', $customPage->theme_color ?? '#007bff') }}" 
                                                   onchange="updatePreview()">
                                            <input type="text" class="form-control" 
                                                   value="{{ old('theme_color', $customPage->theme_color ?? '#007bff') }}" 
                                                   readonly>
                                        </div>
                                        <div class="form-text">This color will be used for buttons and highlights</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Theme Preset</label>
                                        <select class="form-select" onchange="applyThemePreset(this.value)">
                                            <option value="">Custom</option>
                                            <option value="#007bff">Blue (Default)</option>
                                            <option value="#28a745">Green</option>
                                            <option value="#dc3545">Red</option>
                                            <option value="#fd7e14">Orange</option>
                                            <option value="#6f42c1">Purple</option>
                                            <option value="#20c997">Teal</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Note -->
                        <div class="mb-4">
                            <h5 class="mb-3">Payment Instructions</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Payment Note</label>
                                <textarea class="form-control" name="payment_note" rows="3" 
                                          placeholder="Add any special instructions for customers...">{{ old('payment_note', $customPage->payment_note ?? '') }}</textarea>
                                <div class="form-text">This message will be displayed on the checkout page</div>
                            </div>
                        </div>

                        <!-- Redirect URLs -->
                        <div class="mb-4">
                            <h5 class="mb-3">Redirect URLs</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Success URL</label>
                                        <input type="url" class="form-control" name="success_url" 
                                               value="{{ old('success_url', $customPage->success_url ?? '') }}" 
                                               placeholder="https://yoursite.com/success">
                                        <div class="form-text">Redirect customers here after successful payment</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Failure URL</label>
                                        <input type="url" class="form-control" name="failure_url" 
                                               value="{{ old('failure_url', $customPage->failure_url ?? '') }}" 
                                               placeholder="https://yoursite.com/failure">
                                        <div class="form-text">Redirect customers here after failed payment</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Preview</h4>
                    <p class="card-title-desc">See how your checkout page will look</p>
                </div>
                
                <div class="card-body">
                    <div id="checkoutPreview" class="border rounded p-3" style="background: linear-gradient(135deg, var(--preview-color, #007bff), var(--preview-color-dark, #0056b3));">
                        <div class="bg-white rounded p-3 text-center">
                            <!-- Preview Header -->
                            <div class="mb-3" style="background: var(--preview-color, #007bff); color: white; padding: 1rem; border-radius: 10px;">
                                <div id="previewLogo" class="mb-2">
                                    @if($customPage && $customPage->logo_url)
                                        <img src="{{ $customPage->logo_url }}" alt="Logo" style="width: 50px; height: 50px; border-radius: 50%; border: 2px solid white;">
                                    @else
                                        <div style="width: 50px; height: 50px; border-radius: 50%; border: 2px solid white; background: rgba(255,255,255,0.2); display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="ri-store-line"></i>
                                        </div>
                                    @endif
                                </div>
                                <h6 id="previewBusinessName">{{ $customPage->business_name ?? auth()->guard('merchant')->user()->business_name ?? 'Your Business' }}</h6>
                                <h4>₹100.00</h4>
                                <small>TXN123456789</small>
                            </div>

                            <!-- Preview Note -->
                            <div id="previewNote" class="mb-3 p-2 bg-light rounded" style="display: {{ $customPage && $customPage->payment_note ? 'block' : 'none' }};">
                                <small>{{ $customPage->payment_note ?? 'Payment instructions will appear here' }}</small>
                            </div>

                            <!-- Preview QR -->
                            <div class="mb-3">
                                <div class="bg-light rounded p-2 d-inline-block">
                                    <div style="width: 80px; height: 80px; background: #f8f9fa; border: 1px dashed #dee2e6; display: flex; align-items: center; justify-content: center;">
                                        <i class="ri-qr-code-line font-size-24 text-muted"></i>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">Scan QR code with any UPI app</small>
                                </div>
                            </div>

                            <!-- Preview Button -->
                            <button class="btn btn-sm text-white" style="background: var(--preview-color, #007bff); border: none; border-radius: 25px; padding: 0.5rem 1.5rem;">
                                <i class="ri-qrcode-line me-1"></i> Pay with UPI
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="ri-information-line me-1"></i>
                            This is a preview of your checkout page
                        </small>
                    </div>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Quick Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="ri-check-line text-success me-2"></i>
                            <small>Use a square logo for best results</small>
                        </li>
                        <li class="mb-2">
                            <i class="ri-check-line text-success me-2"></i>
                            <small>Choose colors that match your brand</small>
                        </li>
                        <li class="mb-2">
                            <i class="ri-check-line text-success me-2"></i>
                            <small>Keep payment instructions clear and concise</small>
                        </li>
                        <li class="mb-0">
                            <i class="ri-check-line text-success me-2"></i>
                            <small>Test your redirect URLs before going live</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('logoPreview');
            const placeholder = document.getElementById('logoPlaceholder');
            const previewLogo = document.getElementById('previewLogo');
            
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (placeholder) placeholder.style.display = 'none';
            
            // Update preview
            previewLogo.innerHTML = `<img src="${e.target.result}" alt="Logo" style="width: 50px; height: 50px; border-radius: 50%; border: 2px solid white;">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function updatePreview() {
    const colorInput = document.querySelector('input[name="theme_color"]');
    const color = colorInput.value;
    const darkerColor = darkenColor(color, 20);
    
    document.documentElement.style.setProperty('--preview-color', color);
    document.documentElement.style.setProperty('--preview-color-dark', darkerColor);
    
    // Update text input
    colorInput.nextElementSibling.value = color;
}

function applyThemePreset(color) {
    if (color) {
        const colorInput = document.querySelector('input[name="theme_color"]');
        colorInput.value = color;
        updatePreview();
    }
}

function darkenColor(color, percent) {
    const num = parseInt(color.replace("#", ""), 16);
    const amt = Math.round(2.55 * percent);
    const R = (num >> 16) - amt;
    const G = (num >> 8 & 0x00FF) - amt;
    const B = (num & 0x0000FF) - amt;
    return "#" + (0x1000000 + (R < 255 ? R < 1 ? 0 : R : 255) * 0x10000 +
        (G < 255 ? G < 1 ? 0 : G : 255) * 0x100 +
        (B < 255 ? B < 1 ? 0 : B : 255)).toString(16).slice(1);
}

// Update preview when business name changes
document.querySelector('input[name="business_name"]').addEventListener('input', function() {
    document.getElementById('previewBusinessName').textContent = this.value || 'Your Business';
});

// Update preview when payment note changes
document.querySelector('textarea[name="payment_note"]').addEventListener('input', function() {
    const previewNote = document.getElementById('previewNote');
    if (this.value.trim()) {
        previewNote.style.display = 'block';
        previewNote.querySelector('small').textContent = this.value;
    } else {
        previewNote.style.display = 'none';
    }
});

// Initialize preview
updatePreview();
</script>
@endsection
