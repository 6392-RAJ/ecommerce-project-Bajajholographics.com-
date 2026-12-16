@extends('admin.layouts.app')

@section('content')


    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Slab Master</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/admin') }}">Dashboard</a>
                        </li>

                        <li class="breadcrumb-item active">
                            Slab Master
                        </li>
                    </ol>
                </div>

            </div>

        </div>
    </section>


    <!-- Main Content -->
    <section class="content">

        <div class="container-fluid">

            <div class="card">

                <!-- Card Header -->
                <div class="card-header">

                    <h3 class="card-title">
                        Slab Master
                    </h3>
                @if(auth('admin')->user()->hasPermission('slab.create'))
                    <button
                        type="button"
                        class="btn btn-primary float-right"
                        onclick="openAddModal()">

                        <i class="fas fa-plus"></i>
                        Add Slab
                @endif
                    </button>

                </div>


                <!-- Card Body -->
                <div class="card-body">

                    <table
                        id="slabTable"
                        class="table table-bordered table-striped">

                        <thead>

                            <tr>

                                <th width="5%">#</th>

                                <th>Slab Name</th>

                                <th>CGST</th>

                                <th>SGST</th>

                                <th>IGST</th>

                                <th>Status</th>

                                <th width="15%">Action</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($slabs as $index => $slab)

                                <tr>

                                    <td>
                                        {{ $index + 1 }}
                                    </td>

                                    <td>
                                        {{ $slab->name }}
                                    </td>

                                    <td>
                                        {{ number_format($slab->cgst, 2) }}%
                                    </td>

                                    <td>
                                        {{ number_format($slab->sgst, 2) }}%
                                    </td>

                                    <td>
                                        {{ number_format($slab->igst, 2) }}%
                                    </td>

                                    <td>

                                        @if($slab->status == 1)

                                            <span class="badge badge-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>


                                    <td>
                                    @if(auth('admin')->user()->hasPermission('slab.edit'))
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-info"
                                            onclick="editSlab({{ $slab->id }})">

                                            <i class="fas fa-edit"></i>

                                        </button>
                                    @endif
                                    
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning"
                                            onclick="updateSlabStatus({{ $slab->id }})">

                                            <i class="fas fa-power-off"></i>

                                        </button>

                                    @if(auth('admin')->user()->hasPermission('slab.delete'))
                                        <button type="button"
                                            class="btn btn-sm btn-danger"
                                        onclick="deleteSlab({{ $slab->id }})">

                                            <i class="fas fa-trash"></i>

                                        </button>
                                    @endif
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>


<div class="modal fade" id="slabModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="slabModalTitle">
                    Add Slab
                </h5>

                <button type="button" class="close" data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <form id="slabForm">
                @csrf
                <input type="hidden" id="slab_id">

                <div class="modal-body">
                    <!-- Slab Name -->

                    <div class="form-group">

                        <label>Slab Name
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text" class="form-control"
                            id="slab_name" name="name"
                            placeholder="Example: GST 18%">

                    </div>


                    <!-- CGST -->

                    <div class="form-group">

                        <label> CGST (%)
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                class="form-control"
                                id="cgst"
                                name="cgst"
                                placeholder="9.00">

                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>

                        </div>

                    </div>


                    <!-- SGST -->

                    <div class="form-group">

                        <label>SGST (%)
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                class="form-control"
                                id="sgst"
                                name="sgst"
                                placeholder="9.00">

                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>

                        </div>

                    </div>


                    <!-- IGST -->

                    <div class="form-group">

                        <label>
                            IGST (%)
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <input type="number" step="0.01"
                                min="0"
                                max="100"
                                class="form-control"
                                id="igst"
                                name="igst"
                                placeholder="18.00">

                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>

                        </div>

                        <small class="text-muted">
                            IGST should be equal to CGST + SGST.
                        </small>

                    </div>


                    <!-- Status -->

                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" id="slab_status"
                            name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>


                </div>


                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary"
                        id="saveSlabBtn">

                        Save Slab

                    </button>

                </div>

            </form>

        </div>

    </div>
    
<script>

let editMode = false;

function openAddModal()
{
    editMode = false;

    document.getElementById('slabModalTitle').innerText = 'Add Slab';
    document.getElementById('saveSlabBtn').innerText = 'Save Slab';
    document.getElementById('slabForm').reset();
    document.getElementById('slab_id').value = '';

    $('#slabModal').modal('show');
}


document.getElementById('cgst').addEventListener('input', calculateIGST);
document.getElementById('sgst').addEventListener('input', calculateIGST);


function calculateIGST()
{
    let cgst = parseFloat(document.getElementById('cgst').value) || 0;
    let sgst = parseFloat(document.getElementById('sgst').value) || 0;
    let igst = cgst + sgst;

    document.getElementById('igst').value = igst.toFixed(2);
}



document.getElementById('slabForm').addEventListener('submit', function(e) {

    e.preventDefault();

    const form = this;

    const slabIdElement = document.getElementById('slab_id');
    const slabId = slabIdElement ? slabIdElement.value.trim() : '';

    /*
    |--------------------------------------------------------------------------
    | CHECK ADD / UPDATE MODE
    |--------------------------------------------------------------------------
    */

    let url = '';
    let successMessage = '';

    if (slabId) {

        // UPDATE
        url = @json(route('slab.update', ['id' => '__ID__']))
            .replace('__ID__', slabId);

        successMessage = 'Slab updated successfully.';

    } else {

        // ADD
        url = @json(route('slab.store'));

        successMessage = 'Slab added successfully.';
    }


    console.log('Slab ID:', slabId);
    console.log('Slab URL:', url);


    const formData = new FormData(form);

    /*
    |--------------------------------------------------------------------------
    | SEND REQUEST
    |--------------------------------------------------------------------------
    */

    fetch(url, {
        method: 'POST',

        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content'),

            'X-Requested-With': 'XMLHttpRequest',

            'Accept': 'application/json'
        },

        body: formData
    })

    .then(async response => {

        const text = await response.text();

        console.log('HTTP Status:', response.status);
        console.log('Response:', text);

        let data;

        try {
            data = JSON.parse(text);
        } catch (error) {

            throw new Error(
                'Server returned invalid response: ' +
                text.substring(0, 300)
            );
        }

        if (!response.ok) {
            throw new Error(
                data.message || 'Something went wrong.'
            );
        }

        return data;
    })

    .then(data => {

        if (data.status === true) {

            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message || successMessage,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {

                location.reload();

            });

        } else {

            Swal.fire(
                'Warning',
                data.message || 'Unable to save slab.',
                'warning'
            );

        }

    })

    .catch(error => {

        console.error('Slab Save Error:', error);

        Swal.fire(
            'Error',
            error.message || 'Something went wrong.',
            'error'
        );

    });

});



function editSlab(id)
{
    let url = "{{ route('slab.edit', ':id') }}";
    url = url.replace(':id', id);

    console.log('Edit Slab URL:', url);

    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(async response => {

        const text = await response.text();

        console.log('HTTP Status:', response.status);
        console.log('Response URL:', response.url);
        console.log('Raw Response:', text);

        if (!response.ok) {
            throw new Error(
                'HTTP ' + response.status + ': ' + text
            );
        }

        return JSON.parse(text);
    })
    .then(data => {

        console.log('JSON Data:', data);

        if (data.status !== true) {
            Swal.fire(
                'Error',
                data.message || 'Unable to load slab.',
                'error'
            );

            return;
        }

        const slab = data.data;

        console.log('Slab:', slab);

        editMode = true;

        document.getElementById('slabModalTitle').innerText =
            'Edit Slab';

        document.getElementById('saveSlabBtn').innerText =
            'Update Slab';

        document.getElementById('slab_id').value =
            slab.id;

        document.getElementById('slab_name').value =
            slab.name;

        document.getElementById('cgst').value =
            slab.cgst;

        document.getElementById('sgst').value =
            slab.sgst;

        document.getElementById('igst').value =
            slab.igst;

        document.getElementById('slab_status').value =
            slab.status;

        console.log('Form populated successfully');

        $('#slabModal').modal('show');

    })
    .catch(error => {

        console.error('Edit Slab Error:', error);

        Swal.fire({
            icon: 'error',
            title: 'Unable to load slab',
            text: error.message
        });
    });
}


document.addEventListener('DOMContentLoaded', function () {

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const routes = {
        destroy: @json(route('slab.destroy', ['id' => '__ID__'])),
        status: @json(route('slab.status', ['id' => '__ID__']))
    };

    console.log('Slab Routes:', routes);


    function getDeleteUrl(id) {
        return routes.destroy.replace('__ID__', id);
    }


    function getStatusUrl(id) {
        return routes.status.replace('__ID__', id);
    }


    window.deleteSlab = function (id) {

        if (!id) {
            Swal.fire('Error', 'Invalid slab ID.', 'error');
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: 'This slab will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {

            if (!result.isConfirmed) {
                return;
            }

            const url = getDeleteUrl(id);

            console.log('Delete Slab URL:', url);

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(async response => {

                const text = await response.text();

                console.log('Delete HTTP Status:', response.status);
                console.log('Delete Response:', text);

                let data;

                try {
                    data = JSON.parse(text);
                } catch (error) {
                    throw new Error(
                        'Server returned invalid response: ' +
                        text.substring(0, 300)
                    );
                }

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Unable to delete slab.'
                    );
                }

                return data;
            })
            .then(data => {

                if (data.status === true) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });

                } else {

                    Swal.fire(
                        'Warning',
                        data.message || 'Unable to delete slab.',
                        'warning'
                    );

                }
            })
            .catch(error => {

                console.error('Delete Slab Error:', error);

                Swal.fire(
                    'Error',
                    error.message || 'Something went wrong.',
                    'error'
                );

            });

        });
    };

    window.updateSlabStatus = function (id) {

        if (!id) {
            Swal.fire('Error', 'Invalid slab ID.', 'error');
            return;
        }

        const url = getStatusUrl(id);

        console.log('Status Slab URL:', url);

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {

            const text = await response.text();

            console.log('Status HTTP Status:', response.status);
            console.log('Status Response:', text);

            let data;

            try {
                data = JSON.parse(text);
            } catch (error) {
                throw new Error(
                    'Server returned invalid response: ' +
                    text.substring(0, 300)
                );
            }

            if (!response.ok) {
                throw new Error(
                    data.message || 'Unable to update status.'
                );
            }

            return data;
        })
        .then(data => {

            if (data.status === true) {

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message,
                    timer: 1200,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });

            } else {

                Swal.fire(
                    'Warning',
                    data.message || 'Unable to update status.',
                    'warning'
                );

            }
        })
        .catch(error => {

            console.error('Status Slab Error:', error);

            Swal.fire(
                'Error',
                error.message || 'Something went wrong.',
                'error'
            );

        });

    };

});

</script>

@endsection