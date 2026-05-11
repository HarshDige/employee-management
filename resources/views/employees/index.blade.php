@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="text-secondary fw-bold">Employee List</h4>
    <button class="btn text-white fw-semibold px-4 py-2 rounded-3 shadow-sm"
        style="background-color: #9C27B0; border: none;" id="btn-add-employee">
        <i class="fas fa-plus me-1"></i> Add Employee
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table align-middle text-center w-100" id="employeeTable">
                <thead>
                    <tr>
                        <th class="text-center">NAME</th>
                        <th class="text-center">EMAIL</th>
                        <th class="text-center">POSITION</th>
                        <th class="text-center">SALARY</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $employee)
                    <tr id="row-{{ $employee->id }}">
                        <td class="fw-semibold text-dark">{{ $employee->name }}</td>
                        <td class="text-muted">{{ $employee->email }}</td>
                        <td class="text-muted">{{ $employee->position }}</td>
                        <td class="text-dark fw-semibold">{{
                            \App\Helpers\NumberFormatHelper::formatSalary($employee->salary) }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-light rounded-circle text-info shadow-sm btn-view"
                                    data-id="{{ $employee->id }}" style="width: 32px; height: 32px;">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-light rounded-circle text-success shadow-sm btn-edit"
                                    data-id="{{ $employee->id }}" style="width: 32px; height: 32px;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-light rounded-circle text-danger shadow-sm btn-delete"
                                    data-id="{{ $employee->id }}" style="width: 32px; height: 32px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Employee Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold text-dark" id="modalTitle">Employee Form</h5>
                <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="employeeForm">
                    <input type="hidden" id="employee_id" name="id">

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-semibold">Name</label>
                            <input type="text" id="name" name="name"
                                class="form-control rounded-3 bg-light border-0 px-3 py-2" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-semibold">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control rounded-3 bg-light border-0 px-3 py-2" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-semibold">Position</label>
                            <input type="text" id="position" name="position"
                                class="form-control rounded-3 bg-light border-0 px-3 py-2" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-semibold">Salary</label>
                            <input type="number" step="0.01" id="salary" name="salary"
                                class="form-control rounded-3 bg-light border-0 px-3 py-2" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0 text-secondary">Addresses</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                            id="add-address-btn">
                            <i class="fas fa-plus"></i> Add Line
                        </button>
                    </div>

                    <div id="addresses-container">
                        <!-- Addresses will be injected here -->
                    </div>

                    <div class="text-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn text-white fw-bold px-4 py-2 rounded-3 shadow-sm"
                            style="background-color: #9C27B0; border: none;" id="btn-save">
                            <i class="fas fa-save me-1"></i> Save Employee
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Employee Modal -->
<div class="modal fade" id="viewEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold text-dark">Employee Details</h5>
                <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small fw-semibold text-uppercase">Name</label>
                        <p class="fs-6 fw-bold m-0" id="view-name"></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small fw-semibold text-uppercase">Email</label>
                        <p class="fs-6 fw-bold m-0" id="view-email"></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small fw-semibold text-uppercase">Position</label>
                        <p class="fs-6 fw-bold m-0" id="view-position"></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small fw-semibold text-uppercase">Salary</label>
                        <p class="fs-6 fw-bold m-0 text-success" id="view-salary"></p>
                    </div>
                </div>

                <div class="border-top pt-3">
                    <h6 class="fw-bold mb-3 text-secondary">Addresses</h6>
                    <div id="view-addresses-container" class="row">
                        <!-- Addresses injected here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
    // Initialize DataTable
    var table = $('#employeeTable').DataTable({
        "dom": '<"d-flex justify-content-between align-items-center mb-3"l<"ms-auto"f>>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
        "language": {
            "search": "",
            "searchPlaceholder": "Search..."
        },
        "pageLength": 10,
        "ordering": false
    });

    // Style the DataTables generated inputs
    $('.dataTables_filter input').addClass('form-control rounded-pill border-0 bg-light px-4').css('width', '250px');
    $('.dataTables_length select').addClass('form-select rounded-pill border-0 bg-light');

    // Ajax setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let addressIndex = 0;

    function getAddressHtml(index, data = null) {
        return `
        <div class="address-item p-3 mb-3 rounded-4" style="background-color: #f8f9fc; border: 1px solid #e3e6f0;">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small fw-bold">ADDRESS #${index + 1}</span>
                <button type="button" class="btn btn-sm text-danger remove-address p-0"><i class="fas fa-times"></i></button>
            </div>
            ${data && data.id ? `<input type="hidden" name="addresses[${index}][id]" value="${data.id}">` : ''}
            <div class="row">
                <div class="col-md-12 mb-2">
                    <input type="text" name="addresses[${index}][address_line]" class="form-control rounded-3 bg-white border-0 px-3" placeholder="Address Line" value="${data ? data.address_line : ''}" required>
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" name="addresses[${index}][city]" class="form-control rounded-3 bg-white border-0 px-3" placeholder="City" value="${data ? data.city : ''}" required>
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" name="addresses[${index}][state]" class="form-control rounded-3 bg-white border-0 px-3" placeholder="State" value="${data ? data.state : ''}" required>
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" name="addresses[${index}][zip_code]" class="form-control rounded-3 bg-white border-0 px-3" placeholder="Zip" value="${data ? data.zip_code : ''}" required>
                </div>
            </div>
        </div>`;
    }

    // Open Modal for Add
    $('#btn-add-employee').click(function() {
        $('#employeeForm')[0].reset();
        $('#employee_id').val('');
        $('#modalTitle').text('Add Employee');
        $('#addresses-container').html(getAddressHtml(0));
        addressIndex = 1;
        $('#employeeModal').modal('show');
    });

    // Add Address Field
    $('#add-address-btn').click(function() {
        $('#addresses-container').append(getAddressHtml(addressIndex));
        addressIndex++;
    });

    // Remove Address Field
    $(document).on('click', '.remove-address', function() {
        $(this).closest('.address-item').remove();
    });

    // Clear validation errors on input change
    $(document).on('input change', '#employeeForm input', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').remove();
    });

    // Save Form 
    $('#employeeForm').submit(function(e) {
        e.preventDefault();
        
        let id = $('#employee_id').val();
        let url = id ? `/employees/${id}` : `/employees`;
        let type = id ? 'PUT' : 'POST';
        let formData = $(this).serialize();
        
        let btn = $('#btn-save');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

        // Clear previous errors
        $('#employeeForm input').removeClass('is-invalid');
        $('#employeeForm .invalid-feedback').remove();

        $.ajax({
            url: url,
            type: type,
            data: formData,
            success: function(response) {
                $('#employeeModal').modal('hide');
                location.reload(); // Simple reload to refresh datatable data easily
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Employee');
                
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    for (let key in errors) {
                        // Convert dot notation (addresses.0.city) to bracket notation (addresses[0][city])
                        let inputName = key;
                        if (key.includes('.')) {
                            let parts = key.split('.');
                            inputName = parts[0];
                            for (let i = 1; i < parts.length; i++) {
                                inputName += `[${parts[i]}]`;
                            }
                        }
                        
                        let input = $(`[name="${inputName}"]`);
                        if (input.length) {
                            input.addClass('is-invalid');
                            if (input.siblings('.invalid-feedback').length === 0) {
                                input.after(`<div class="invalid-feedback fw-bold">${errors[key][0]}</div>`);
                            } else {
                                input.siblings('.invalid-feedback').text(errors[key][0]);
                            }
                        }
                    }
                } else {
                    alert('Error saving data. Please try again.');
                }
            }
        });
    });

    // Open Modal for Edit
    $(document).on('click', '.btn-edit', function() {
        let id = $(this).data('id');
        
        $.ajax({
            url: `/employees/${id}/edit`,
            type: 'GET',
            success: function(response) {
                let emp = response.data;
                $('#employee_id').val(emp.id);
                $('#name').val(emp.name);
                $('#email').val(emp.email);
                $('#position').val(emp.position);
                $('#salary').val(emp.salary);
                $('#modalTitle').text('Edit Employee');
                
                $('#addresses-container').empty();
                addressIndex = 0;
                
                if (emp.addresses.length > 0) {
                    emp.addresses.forEach(function(addr) {
                        $('#addresses-container').append(getAddressHtml(addressIndex, addr));
                        addressIndex++;
                    });
                } else {
                    $('#addresses-container').append(getAddressHtml(0));
                    addressIndex = 1;
                }
                
                $('#employeeModal').modal('show');
            }
        });
    });

    // Delete Employee
    $(document).on('click', '.btn-delete', function() {
        if(confirm('Are you sure you want to delete this employee?')) {
            let id = $(this).data('id');
            $.ajax({
                url: `/employees/${id}`,
                type: 'DELETE',
                success: function(response) {
                    location.reload();
                }
            });
        }
    });

    // Open Modal for View
    $(document).on('click', '.btn-view', function() {
        let id = $(this).data('id');
        
        $.ajax({
            url: `/employees/${id}/edit`,
            type: 'GET',
            success: function(response) {
                let emp = response.data;
                $('#view-name').text(emp.name);
                $('#view-email').text(emp.email);
                $('#view-position').text(emp.position);
                
                let formattedSalary = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(emp.salary);
                $('#view-salary').text(formattedSalary);
                
                $('#view-addresses-container').empty();
                
                if (emp.addresses && emp.addresses.length > 0) {
                    emp.addresses.forEach(function(addr, index) {
                        let html = `
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light border-0 h-100 rounded-3">
                                <div class="card-body">
                                    <h6 class="card-title text-primary small fw-bold">ADDRESS #${index + 1}</h6>
                                    <p class="card-text mb-0 small">
                                        ${addr.address_line}<br>
                                        ${addr.city}, ${addr.state} - ${addr.zip_code}
                                    </p>
                                </div>
                            </div>
                        </div>`;
                        $('#view-addresses-container').append(html);
                    });
                } else {
                    $('#view-addresses-container').html('<div class="col-12"><p class="text-muted small">No addresses found.</p></div>');
                }
                
                $('#viewEmployeeModal').modal('show');
            }
        });
    });
});
</script>
@endpush