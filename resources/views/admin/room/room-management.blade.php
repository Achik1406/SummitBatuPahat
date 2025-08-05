@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')


		<!-- MAIN -->
		<main>

		@if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            confirmButtonText: 'OK',
            timer: 5000,
            timerProgressBar: true
        });
    </script>
@endif

			<div class="head-title">
				<div class="left">
					<h1>Room Management</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">Room Management</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Home</a>
						</li>
					</ul>
				</div>
			</div>

			<ul class="box-info">
				<li>
					<i class='bx bxs-calendar-check' ></i>
					<span class="text">
						<h3>1020</h3>
						<p>New Order</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-group' ></i>
					<span class="text">
						<h3>2834</h3>
						<p>Visitors</p>
					</span>
				</li>
				<li>
					<i class='bx bxs-dollar-circle' ></i>
					<span class="text">
						<h3>N$2543.00</h3>
						<p>Total Sales</p>
					</span>
				</li>
			</ul>

<h1 class="page-header">Accommodations
        <small>accommodation item list...</small>
    </h1>
    <div class="center-button">
        <a href="{{ route('admin.rooms.create-room') }}" class="btn">Add Item</a>
    </div>
    <!-- END page-header -->
    <!-- BEGIN panel -->
    <div class="panel panel-inverse">
        <div class="panel-heading">
            <h4 class="panel-title">Item List</h4>
            <div class="panel-heading-btn">
                <a href="javascript:" class="btn btn-xs btn-icon btn-default" data-toggle="panel-expand"><i class="fas fa-expand"></i></a>
                <a href="javascript:" id="table-reload" class="btn btn-xs btn-icon btn-success" data-toggle="panel-reload"><i class="fas fa-redo"></i></a>
                <a href="javascript:" class="btn btn-xs btn-icon btn-warning" data-toggle="panel-collapse"><i class="fas fa-minus"></i></a>
            </div>
        </div>
        <div class="panel-body">
            <table id="data-table" class="table table-striped table-bordered align-middle">
                <thead>
                <tr>
                    <th width="1%">ID</th>
                    <th class="text-nowrap">Title</th>
                    <th class="text-nowrap">Summary</th>
                    <th class="text-nowrap">Detail</th>
                    <th class="text-nowrap">Action</th>
                </tr>
                </thead>
                <tbody>
                <tr class="odd">
                    <td valign="top" colspan="8" class="dataTables_empty">Loading...</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection



@push('css')
<link href="{{ asset('assets/plugins/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet"/>
<link href="{{ asset('assets/plugins/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet"/>
<link href="{{ asset('assets/plugins/switchery/dist/switchery.min.css') }}" rel="stylesheet"/>
{{--<link href="/assets/plugins/select-picker/dist/picker.min.css" rel="stylesheet" />--}}

@endpush
@push('scripts')
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>


<script>
    let dataTable;
    

    $(document).ready(function () {
        dataTable = $('#data-table').DataTable({
            
            responsive: true,
            ajax: {
                url: "{{ route('admin.rooms.data') }}",
                type: "GET",
                dataType: "json",
                dataSrc: 'data',
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('Authorization', 'Bearer {{ auth()->user()->api_token }}');
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error:", jqXHR.responseText);
                }
            },
            columns: [
                { data: 'id' },
                { data: 'title' },
                { data: 'summary' },
                {
                    data: 'detail',
                    render: function(data) {
                        return data?.length < 30 ? data : data.substring(0, 30) + "...";
                    }
                },
                {
                    data: null,
                    render: function(data) {
                        return `
                            <a href="/admin/rooms/${data.id}/edit" class="btn btn-success btn-icon btn-sm ms-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-icon btn-sm ms-1" onclick="onDeleteBtn(${data.id})">
                                <i class="fa fa-trash"></i>
                            </button>`;
                    }
                }
            ]
        });

        $("#table-reload").click(function () {
            reloadTable();
        });
    });

    function reloadTable() {
        if (dataTable) {
            dataTable.ajax.reload();
        }
    }

    function onDeleteBtn(id) {
        swal({
            title: 'Are you sure?',
            text: 'You will not be able to recover this item!',
            icon: 'warning',
            buttons: {
                cancel: {
                    text: 'Cancel',
                    visible: true,
                    className: 'btn btn-default',
                    closeModal: true,
                },
                confirm: {
                    text: 'Delete',
                    visible: true,
                    className: 'btn btn-danger',
                    closeModal: true
                }
            }
        }).then(function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: "DELETE",
                    url: `/admin/rooms/${id}`,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success: function (response) {
                        dataTable.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Room has been deleted successfully.',
                            timer: 3000,
                            timerProgressBar: true
                        });
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed!',
                            text: 'Failed to delete the room.',
                            timer: 3000,
                            timerProgressBar: true
                        });
                    }

                });
            }
        });
    }

    function imgerr(img) {
        img.src = "/images/noimage.png";
    }
</script>
@endpush