@extends('frontend.layouts.master')

@section('title', 'Saved Addresses - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<div class="container py-5">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'My Account' => route('customer.dashboard'),
            'Saved Addresses' => null,
        ]
    ])
    <div class="row g-4">
        <!-- Customer Account Sidebar -->
        <div class="col-md-3">
            @include('frontend.account.partials.sidebar')
        </div>

        <!-- Saved Addresses Main Content -->
        <div class="col-md-9">
            <div class="card th-account-card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-location-dot me-2 text-dark"></i> Saved Delivery Addresses</h5>
                        <small class="text-muted">Manage your delivery destinations (Home, Office, Work, Other) for fast checkout.</small>
                    </div>
                    <button type="button" class="btn btn-dark btn-sm rounded-2 px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                        <i class="fa-solid fa-plus me-1"></i> Add New Address
                    </button>
                </div>

                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-dark alert-dismissible fade show mb-4 rounded-2" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-2" role="alert">
                            <ul class="mb-0 small ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($addresses->isEmpty())
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fa-solid fa-map-location-dot text-muted" style="font-size: 3.5rem; opacity: 0.4;"></i>
                            </div>
                            <h5 class="fw-bold text-dark">No saved addresses yet</h5>
                            <p class="text-muted small mb-4">Add your home, office, or work shipping addresses to speed up your checkout.</p>
                            <button type="button" class="btn btn-dark px-4 py-2" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                                <i class="fa-solid fa-plus me-1"></i> Add Your First Address
                            </button>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($addresses as $addr)
                                @php
                                    $lbl = strtolower($addr->label ?? 'home');
                                    $iconClass = match($lbl) {
                                        'office' => 'fa-building',
                                        'work' => 'fa-briefcase',
                                        'home' => 'fa-house',
                                        default => 'fa-tag',
                                    };
                                @endphp
                                <div class="col-lg-6">
                                    <div class="border rounded-3 p-3 position-relative h-100 d-flex flex-column justify-content-between {{ $addr->is_default ? 'border-dark shadow-sm bg-light-subtle' : 'border-light-subtle' }}" style="{{ $addr->is_default ? 'border-width: 2px !important;' : '' }}">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge {{ $addr->is_default ? 'bg-dark text-white' : 'bg-light text-dark border' }} px-2 py-1 text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                                    <i class="fa-solid {{ $iconClass }} me-1"></i>
                                                    {{ ucfirst($addr->label ?? 'Home') }}
                                                </span>
                                                @if($addr->is_default)
                                                    <span class="badge bg-success-subtle text-success border border-success px-2 py-1 small">
                                                        <i class="fa-solid fa-check me-1"></i> Default Shipping
                                                    </span>
                                                @endif
                                            </div>

                                            <h6 class="fw-bold text-dark mb-1">{{ $addr->name }}</h6>
                                            <p class="small text-muted mb-2">
                                                <i class="fa-solid fa-phone me-1"></i> {{ $addr->phone }}
                                                @if($addr->email)
                                                    <span class="mx-1">•</span> <i class="fa-solid fa-envelope me-1"></i> {{ $addr->email }}
                                                @endif
                                            </p>
                                            <p class="small text-dark mb-3" style="line-height: 1.5;">
                                                {{ $addr->address }}<br>
                                                {{ $addr->city }}{{ $addr->state ? ', ' . $addr->state : '' }} {{ $addr->zip ? '- ' . $addr->zip : '' }}<br>
                                                {{ $addr->country ?? 'India' }}
                                            </p>
                                        </div>

                                        <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2 flex-wrap mt-auto">
                                            <div>
                                                @if(!$addr->is_default)
                                                    <form action="{{ route('customer.addresses.default', $addr->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-link text-dark p-0 small fw-semibold text-decoration-none" title="Set as default address">
                                                            <i class="fa-solid fa-star me-1 text-warning"></i> Set as Default
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-outline-dark btn-sm py-1 px-2" onclick="editAddress({{ json_encode($addr) }})" title="Edit Address">
                                                    <i class="fa-solid fa-pencil me-1"></i> Edit
                                                </button>
                                                @if(!$addr->is_default)
                                                    <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2" onclick="confirmDeleteAddress({{ json_encode($addr) }})" title="Delete Address">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 1: Add New Address -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold" id="addAddressModalLabel"><i class="fa-solid fa-plus me-2"></i> Add Delivery Address</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customer.addresses.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Address Title / Type Pills -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-uppercase d-block mb-2">Address Title / Type <span class="text-danger">*</span></label>
                            <input type="hidden" name="label" id="add_label_input" value="Home">
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-dark btn-sm rounded-pill px-3 address-type-btn active" data-target="add_label_input" data-custom-wrapper="addCustomLabelWrapper" data-custom-input="add_custom_label" data-value="Home">
                                    <i class="fa-solid fa-house me-1"></i> Home
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 address-type-btn" data-target="add_label_input" data-custom-wrapper="addCustomLabelWrapper" data-custom-input="add_custom_label" data-value="Office">
                                    <i class="fa-solid fa-building me-1"></i> Office
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 address-type-btn" data-target="add_label_input" data-custom-wrapper="addCustomLabelWrapper" data-custom-input="add_custom_label" data-value="Work">
                                    <i class="fa-solid fa-briefcase me-1"></i> Work
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 address-type-btn" data-target="add_label_input" data-custom-wrapper="addCustomLabelWrapper" data-custom-input="add_custom_label" data-value="Other">
                                    <i class="fa-solid fa-tag me-1"></i> Other
                                </button>
                            </div>
                        </div>

                        <!-- Custom Address Title Textbox for Other -->
                        <div id="addCustomLabelWrapper" class="col-12" style="display: none;">
                            <label class="form-label small fw-semibold text-uppercase">Specify Title for Other <span class="text-danger">*</span></label>
                            <input type="text" name="custom_label" id="add_custom_label" class="form-control form-control-sm" placeholder="e.g. Parents House, Vacation Villa, Warehouse, Studio">
                            <small class="text-muted">Enter a custom nickname for this address.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ old('phone', $user->phone) }}" placeholder="+1 555-0199" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email', $user->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Postal / ZIP Code <span class="text-danger">*</span></label>
                            <input type="text" name="zip" class="form-control form-control-sm" placeholder="e.g. 400001" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-uppercase">Street Address <span class="text-danger">*</span></label>
                            <textarea name="address" rows="2" class="form-control form-control-sm" placeholder="House/Flat No., Building Name, Street" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control form-control-sm" placeholder="e.g. Mumbai, New York" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">State / Province</label>
                            <input type="text" name="state" class="form-control form-control-sm" placeholder="e.g. Maharashtra, NY">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="addIsDefault" {{ $addresses->isEmpty() ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="addIsDefault">
                                    Set as default shipping address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark btn-sm px-4 fw-semibold">Save Address</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Edit Address -->
<div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold" id="editAddressModalLabel"><i class="fa-solid fa-pencil me-2"></i> Edit Delivery Address</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editAddressForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Address Title / Type Pills -->
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-uppercase d-block mb-2">Address Title / Type <span class="text-danger">*</span></label>
                            <input type="hidden" name="label" id="edit_label_input" value="Home">
                            <div class="d-flex gap-2 flex-wrap" id="editLabelPills">
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 address-type-btn" data-target="edit_label_input" data-custom-wrapper="editCustomLabelWrapper" data-custom-input="edit_custom_label" data-value="Home">
                                    <i class="fa-solid fa-house me-1"></i> Home
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 address-type-btn" data-target="edit_label_input" data-custom-wrapper="editCustomLabelWrapper" data-custom-input="edit_custom_label" data-value="Office">
                                    <i class="fa-solid fa-building me-1"></i> Office
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 address-type-btn" data-target="edit_label_input" data-custom-wrapper="editCustomLabelWrapper" data-custom-input="edit_custom_label" data-value="Work">
                                    <i class="fa-solid fa-briefcase me-1"></i> Work
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 address-type-btn" data-target="edit_label_input" data-custom-wrapper="editCustomLabelWrapper" data-custom-input="edit_custom_label" data-value="Other">
                                    <i class="fa-solid fa-tag me-1"></i> Other
                                </button>
                            </div>
                        </div>

                        <!-- Custom Address Title Textbox for Other -->
                        <div id="editCustomLabelWrapper" class="col-12" style="display: none;">
                            <label class="form-label small fw-semibold text-uppercase">Specify Title for Other <span class="text-danger">*</span></label>
                            <input type="text" name="custom_label" id="edit_custom_label" class="form-control form-control-sm" placeholder="e.g. Parents House, Vacation Villa, Warehouse, Studio">
                            <small class="text-muted">Enter a custom nickname for this address.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="edit_phone" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Email Address</label>
                            <input type="email" name="email" id="edit_email" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">Postal / ZIP Code <span class="text-danger">*</span></label>
                            <input type="text" name="zip" id="edit_zip" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-uppercase">Street Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="edit_address" rows="2" class="form-control form-control-sm" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" id="edit_city" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase">State / Province</label>
                            <input type="text" name="state" id="edit_state" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="edit_is_default">
                                <label class="form-check-label small fw-semibold" for="edit_is_default">
                                    Set as default shipping address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark btn-sm px-4 fw-semibold">Update Address</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 3: Delete Address Confirmation Modal -->
<div class="modal fade" id="deleteAddressModal" tabindex="-1" aria-labelledby="deleteAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold" id="deleteAddressModalLabel"><i class="fa-solid fa-trash-can me-2"></i> Remove Delivery Address</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteAddressForm" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4">
                    <p class="text-dark mb-3">Are you sure you want to permanently delete this address from your address book?</p>
                    
                    <!-- Address Details Preview Box -->
                    <div class="p-3 bg-light border rounded-2 mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-dark text-white text-uppercase" id="deleteModalLabelBadge" style="font-size: 0.72rem; letter-spacing: 0.05em;">Home</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1" id="deleteModalName"></h6>
                        <div class="small text-muted mb-2" id="deleteModalPhone"></div>
                        <div class="small text-secondary" id="deleteModalAddress" style="line-height: 1.5;"></div>
                    </div>

                    <div class="text-danger small">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold">
                        <i class="fa-solid fa-trash me-1"></i> Delete Address
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Address type pill buttons click handler
    document.querySelectorAll('.address-type-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const val = this.getAttribute('data-value');
            const input = document.getElementById(targetId);
            if (input) input.value = val;

            const parent = this.closest('.d-flex');
            if (parent) {
                parent.querySelectorAll('.address-type-btn').forEach(b => {
                    b.classList.remove('btn-dark', 'active');
                    b.classList.add('btn-outline-secondary');
                });
                this.classList.remove('btn-outline-secondary');
                this.classList.add('btn-dark', 'active');
            }

            // Toggle custom label text input for Other
            const customWrapperId = this.getAttribute('data-custom-wrapper');
            const customInputId = this.getAttribute('data-custom-input');
            const wrapper = document.getElementById(customWrapperId);
            const customInput = document.getElementById(customInputId);

            if (wrapper) {
                if (val === 'Other') {
                    wrapper.style.display = 'block';
                    if (customInput) customInput.focus();
                } else {
                    wrapper.style.display = 'none';
                    if (customInput) customInput.value = '';
                }
            }
        });
    });
});

function editAddress(addr) {
    const form = document.getElementById('editAddressForm');
    form.action = "{{ url('customer/addresses') }}/" + addr.id;

    const rawLabel = addr.label || 'Home';
    const standardLabels = ['home', 'office', 'work'];
    const isStandard = standardLabels.includes(rawLabel.toLowerCase());
    const labelType = isStandard ? rawLabel : 'Other';

    document.getElementById('edit_label_input').value = labelType;

    // Highlight matching pill
    document.querySelectorAll('#editLabelPills .address-type-btn').forEach(b => {
        if (b.getAttribute('data-value').toLowerCase() === labelType.toLowerCase()) {
            b.classList.remove('btn-outline-secondary');
            b.classList.add('btn-dark', 'active');
        } else {
            b.classList.remove('btn-dark', 'active');
            b.classList.add('btn-outline-secondary');
        }
    });

    const editCustomWrapper = document.getElementById('editCustomLabelWrapper');
    const editCustomInput = document.getElementById('edit_custom_label');
    if (editCustomWrapper && editCustomInput) {
        if (!isStandard) {
            editCustomWrapper.style.display = 'block';
            editCustomInput.value = rawLabel;
        } else {
            editCustomWrapper.style.display = 'none';
            editCustomInput.value = '';
        }
    }

    document.getElementById('edit_name').value = addr.name || '';
    document.getElementById('edit_phone').value = addr.phone || '';
    document.getElementById('edit_email').value = addr.email || '';
    document.getElementById('edit_address').value = addr.address || '';
    document.getElementById('edit_city').value = addr.city || '';
    document.getElementById('edit_state').value = addr.state || '';
    document.getElementById('edit_zip').value = addr.zip || '';
    document.getElementById('edit_is_default').checked = addr.is_default ? true : false;

    const modal = new bootstrap.Modal(document.getElementById('editAddressModal'));
    modal.show();
}

function confirmDeleteAddress(addr) {
    const form = document.getElementById('deleteAddressForm');
    form.action = "{{ url('customer/addresses') }}/" + addr.id;

    const lbl = (addr.label || 'Home').toLowerCase();
    const iconClass = (lbl === 'office') ? 'fa-building' : ((lbl === 'work') ? 'fa-briefcase' : ((lbl === 'home') ? 'fa-house' : 'fa-tag'));

    document.getElementById('deleteModalLabelBadge').innerHTML = '<i class="fa-solid ' + iconClass + ' me-1"></i> ' + (addr.label || 'Home');
    document.getElementById('deleteModalName').textContent = addr.name || '';
    document.getElementById('deleteModalPhone').innerHTML = '<i class="fa-solid fa-phone me-1"></i> ' + (addr.phone || '') + (addr.email ? ' • ' + addr.email : '');

    let fullAddress = addr.address || '';
    if (addr.city) fullAddress += '<br>' + addr.city;
    if (addr.state) fullAddress += ', ' + addr.state;
    if (addr.zip) fullAddress += ' - ' + addr.zip;
    if (addr.country) fullAddress += '<br>' + addr.country;
    document.getElementById('deleteModalAddress').innerHTML = fullAddress;

    const modal = new bootstrap.Modal(document.getElementById('deleteAddressModal'));
    modal.show();
}
</script>
@endsection
