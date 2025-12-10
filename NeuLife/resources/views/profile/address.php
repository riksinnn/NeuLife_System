<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Addresses | NeuLife</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .life-gradient {
            background: linear-gradient(90deg, #20B2AA 0%, #3CB371 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .address-card {
            transition: all 0.2s ease-in-out;
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
        }
        .address-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        .default-badge {
            background-color: #3CB371; /* Matches the life gradient color */
        }
    </style>
</head>
<body>

{{-- Mock Header (Simplified) --}}
<header class="bg-white shadow-sm mb-5">
    <div class="container py-3">
        <h3 class="fw-bold mb-0">
            <span class="text-primary">Neu</span><span class="life-gradient">Life</span>
        </h3>
    </div>
</header>


<main class="container my-5">

    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-map-marked-alt me-2 text-primary"></i>
                Manage Your Addresses
            </h1>
        </div>
    </div>

    {{-- Address List and Add Button --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <p class="text-muted mb-0">Saved addresses for fast checkout.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addressModal">
                <i class="fas fa-plus me-1"></i> Add New Address
            </button>
        </div>
    </div>

    <div class="row g-4">
        {{-- MOCK ADDRESSES LOOP --}}
        @php
            // Mock data for demonstration purposes
            $addresses = [
                (object)['id' => 1, 'name' => 'Home', 'recipient' => 'Jane Doe', 'line1' => '123 E-Commerce St.', 'city' => 'Manila', 'zip' => '1008', 'phone' => '0917 123 4567', 'is_default' => true],
                (object)['id' => 2, 'name' => 'Work', 'recipient' => 'Jane Doe', 'line1' => '456 Tech Plaza', 'city' => 'Makati', 'zip' => '1226', 'phone' => '0917 987 6543', 'is_default' => false]
            ];
        @endphp

        @forelse ($addresses as $address)
            <div class="col-lg-6">
                <div class="address-card p-4 h-100 shadow-sm @if($address->is_default) border-primary border-3 @endif">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title fw-bold mb-0">{{ $address->name }}</h5>
                        @if($address->is_default)
                            <span class="badge default-badge text-white py-2 px-3">
                                <i class="fas fa-check-circle me-1"></i> Default
                            </span>
                        @endif
                    </div>

                    <p class="mb-1">
                        <strong>Recipient:</strong> {{ $address->recipient }}
                    </p>
                    <p class="mb-1">
                        <strong>Phone:</strong> {{ $address->phone }}
                    </p>
                    <p class="text-muted mb-3">
                        {{ $address->line1 }}, {{ $address->city }}, {{ $address->zip }}
                    </p>

                    <div class="d-flex gap-2 pt-2 border-top">
                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#addressModal" data-address-id="{{ $address->id }}">
                            <i class="fas fa-edit"></i> Edit
                        </button>

                        <form action="{{ route('addresses.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this address?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>

                        @if(!$address->is_default)
                            <form action="{{ route('addresses.set_default', $address->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    Set as Default
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    You haven't added any addresses yet. Click 'Add New Address' to get started!
                </div>
            </div>
        @endforelse
    </div>
</main>


{{-- Add/Edit Address Modal --}}
<div class="modal fade" id="addressModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addressModalLabel">Add New Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addressForm" action="{{ route('addresses.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="address_name" class="form-label">Address Name (e.g., Home, Office)</label>
                            <input type="text" class="form-control" id="address_name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="recipient_name" class="form-label">Recipient Name</label>
                            <input type="text" class="form-control" id="recipient_name" name="recipient" required>
                        </div>
                        <div class="col-12">
                            <label for="address_line1" class="form-label">Street Address / House No.</label>
                            <input type="text" class="form-control" id="address_line1" name="line1" placeholder="Apartment, studio, or floor" required>
                        </div>
                        <div class="col-md-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" required>
                        </div>
                        <div class="col-md-3">
                            <label for="zip_code" class="form-label">Zip Code</label>
                            <input type="text" class="form-control" id="zip_code" name="zip" required>
                        </div>
                        <div class="col-md-3">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone_number" name="phone" required>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1">
                                <label class="form-check-label" for="is_default">
                                    Set as default shipping address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="modalSaveButton">Save Address</button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- Footer (Simplified) --}}
<footer class="bg-light text-center py-3 mt-5 border-top">
    <small class="text-muted">© {{ date('Y') }} NeuLife. All rights reserved.</small>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // JavaScript to handle populating the modal for editing and dynamically changing the modal title/action.
    document.addEventListener('DOMContentLoaded', function () {
        const addressModal = document.getElementById('addressModal');
        const addressForm = document.getElementById('addressForm');
        const modalLabel = document.getElementById('addressModalLabel');
        const modalSaveButton = document.getElementById('modalSaveButton');

        addressModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const addressId = button.getAttribute('data-address-id');

            // Reset form for "Add New Address" default state
            addressForm.reset();
            addressForm.action = "{{ route('addresses.store') }}";
            modalLabel.textContent = 'Add New Address';
            modalSaveButton.textContent = 'Save Address';

            // Find and remove any existing method spoofing for PUT/PATCH (for Laravel)
            const existingMethodField = addressForm.querySelector('input[name="_method"]');
            if (existingMethodField) {
                existingMethodField.remove();
            }

            if (addressId) {
                // If addressId exists, we are in Edit mode
                modalLabel.textContent = 'Edit Address';
                modalSaveButton.textContent = 'Update Address';
                
                // Set the action to the update route (assuming PUT method)
                addressForm.action = "{{ route('addresses.update', 0) }}".replace('/0', '/' + addressId);

                // Add method spoofing for PUT/PATCH (required by Laravel for resource routing)
                const methodInput = document.createElement('input');
                methodInput.setAttribute('type', 'hidden');
                methodInput.setAttribute('name', '_method');
                methodInput.setAttribute('value', 'PUT');
                addressForm.appendChild(methodInput);

                // --- MOCK: In a real application, you would make an AJAX call here ---
                // e.g., fetch('/addresses/' + addressId) to get the data,
                // and then populate the form fields.
                // For this example, we'll manually pull from the mock data if available
                const mockAddress = {
                    '1': { name: 'Home', recipient: 'Jane Doe', line1: '123 E-Commerce St.', city: 'Manila', zip: '1008', phone: '0917 123 4567', is_default: true },
                    '2': { name: 'Work', recipient: 'Jane Doe', line1: '456 Tech Plaza', city: 'Makati', zip: '1226', phone: '0917 987 6543', is_default: false }
                }[addressId];

                if (mockAddress) {
                    document.getElementById('address_name').value = mockAddress.name;
                    document.getElementById('recipient_name').value = mockAddress.recipient;
                    document.getElementById('address_line1').value = mockAddress.line1;
                    document.getElementById('city').value = mockAddress.city;
                    document.getElementById('zip_code').value = mockAddress.zip;
                    document.getElementById('phone_number').value = mockAddress.phone;
                    document.getElementById('is_default').checked = mockAddress.is_default;
                }
            }
        });
    });
</script>

</body>
</html>