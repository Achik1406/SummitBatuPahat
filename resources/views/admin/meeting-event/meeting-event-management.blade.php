@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<main>
    <div class="head-title">
				<div class="left">
					<h1>Meeting Event Management</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">Meeting Event Management</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Home</a>
						</li>
					</ul>
				</div>
			</div>

    <ul class="box-info">
        <li><i class='bx bxs-calendar-check'></i><span class="text"><h3>1020</h3><p>New Order</p></span></li>
        <li><i class='bx bxs-group'></i><span class="text"><h3>2834</h3><p>Visitors</p></span></li>
        <li><i class='bx bxs-dollar-circle'></i><span class="text"><h3>N$2543.00</h3><p>Total Sales</p></span></li>
    </ul>
    <h1 class="page-header">
        <small>Meeting & Event Package list...</small>
    </h1>
     <div class="center-button">
    <a href="{{ route('admin.meetings.create-meeting') }}" class="btn btn-primary mb-3">Add Item</a>
</div>
    <div class="panel panel-inverse">
        <div class="panel-heading">
            <h4 class="panel-title">Item List</h4>
            <div class="panel-heading-btn">
                <a href="javascript:" class="btn btn-xs btn-icon btn-default" data-toggle="panel-expand"><i class="fa fa-expand"></i></a>
                <a href="javascript:" id="table-reload" class="btn btn-xs btn-icon btn-success" data-toggle="panel-reload"><i class="fa fa-redo"></i></a>
                <a href="javascript:" class="btn btn-xs btn-icon btn-warning" data-toggle="panel-collapse"><i class="fa fa-minus"></i></a>
            </div>
        </div>
        <div class="panel-body">
            <table id="data-table" class="table table-striped table-bordered align-middle">
                <thead>
                <tr>
                    <th width="1%">ID</th>
                    <th class="text-nowrap">Title</th>
                    <th class="text-nowrap">Price</th>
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

    

    <h1 class="page-header">
        <small>Floor Plan</small>
    </h1>
    <a href="" class="btn btn-primary mb-3">Add Item</a>
   <div class="row" id="floorplan-gallery">
    </div>
    <hr class="section-divider my-4">
    <h1 class="page-header">
        <small>Seating Plan</small>
    </h1>
    <a href="" class="btn btn-primary mb-3">Add Item</a>
   <div class="row" id="seatingplan-gallery">
    </div>
</main>
@endsection
