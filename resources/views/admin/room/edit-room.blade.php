@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
		<!-- MAIN -->
		<main>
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

<h1 class="page-header">Edit Item</h1>
    <div class="panel panel-inverse">
        <div class="panel-heading">
            <h4 class="panel-title">edit Item</h4>
            <div class="panel-heading-btn">
                <a href="javascript:" class="btn btn-xs btn-icon btn-default" data-toggle="panel-expand"><i class="fa fa-expand"></i></a>
                <a href="javascript:" class="btn btn-xs btn-icon btn-success" data-toggle="panel-reload"><i class="fa fa-redo"></i></a>
                <a href="javascript:" class="btn btn-xs btn-icon btn-warning" data-toggle="panel-collapse"><i class="fa fa-minus"></i></a>
            </div>
        </div>
        <div class="panel-body">
            <form id="ccrt2" action="{{ route('admin.rooms.update', $room->id) }}" method="POST" class="form-horizontal" data-parsley-validate="true" name="review-update-form" novalidate="">
        @csrf
        @method('PATCH')

        <div class="form-group row mb-3">
            <label class="col-lg-2 col-form-label form-label" for="title">Title * :</label>
            <div class="col-lg-8">
                <input class="form-control" type="text" id="title" name="title" placeholder="Required" data-parsley-required="true" value="{{ old('title', $room->title) }}">
            </div>
        </div>

        <div class="form-group row mb-3">
                    <label class="col-lg-2 col-form-label form-label" for="price">Price * :</label>
                    <div class="col-lg-8">
                        <input class="form-control" type="text" id="price" name="price" placeholder="Required" data-parsley-required="true" value="{{ old('price', $room->price) }}">
                    </div>
                </div>

        <div class="form-group row mb-3">
            <label class="col-lg-2 col-form-label form-label" for="summary">Summary * :</label>
            <div class="col-lg-8">
                <input class="form-control" type="text" id="summary" name="summary" placeholder="Required" data-parsley-required="true" value="{{ old('summary', $room->summary) }}">
            </div>
        </div>

        <div class="form-group row mb-3">
            <label class="col-lg-2 col-form-label form-label" for="overview">Overview :</label>
            <div class="col-lg-8">
                <input class="form-control" type="text" id="overview" name="overview" value="{{ old('overview', $room->overview) }}">
            </div>
        </div>

        <div class="form-group row mb-3">
            <label class="col-lg-2 col-form-label form-label" for="beds">Beds :</label>
            <div class="col-lg-8">
                <input class="form-control" type="text" id="beds" name="beds" value="{{ old('beds', $room->beds) }}">
            </div>
        </div>

        <div class="form-group row mb-3">
            <label class="col-lg-2 col-form-label form-label" for="occupancy">Occupancy :</label>
            <div class="col-lg-8">
                <input class="form-control" type="text" id="occupancy" name="occupancy" value="{{ old('occupancy', $room->occupancy) }}">
            </div>
        </div>

        <div class="form-group row mb-3">
            <label class="col-lg-2 col-form-label form-label" for="extra_bed">Extra Bed :</label>
            <div class="col-lg-8">
                <input class="form-control" type="text" id="extra_bed" name="extra_bed" value="{{ old('extra_bed', $room->extra_bed) }}">
            </div>
        </div>

        <div class="form-group row mb-3">
            <label class="col-lg-2 col-form-label form-label" for="size">Size :</label>
            <div class="col-lg-8">
                <input class="form-control" type="text" id="size" name="size" value="{{ old('size', $room->size) }}">
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="col-form-label form-label" for="detail">Detail * :</label>
            <div class="">
                <textarea class="textarea form-control" id="detail" name="detail" rows="20" data-parsley-required="true">{{ old('detail', $room->detail) }}</textarea>
            </div>
        </div>

        <div class="mb-3 dropzone" id="dropzone">
            <div class="dz-message needsclick">
                Drop file <b>here</b> or <b>click</b> to upload.<br />
            </div>
        </div>

        <div class="form-group row">
            <label class="col-lg-2 col-form-label form-label">&nbsp;</label>
            <div class="col-lg-8">
                <button type="submit" class="btn btn-primary create-user" id="submit-btn" disabled>Save</button>
            </div>
        </div>
    </form>
        </div>
    </div>

@endsection

@push('css')
    <link href="/assets/plugins/dropzone/dist/min/dropzone.min.css" rel="stylesheet" />
    <link href="/assets/plugins/bootstrap3-wysihtml5-bower/dist/bootstrap3-wysihtml5.min.css" rel="stylesheet" />
    <link href="/assets/plugins/select2/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .dropzone {
        border: 2px dashed #007bff;
        border-radius: 5px;
        background: #f8f9fa;
        padding: 30px;
        width: 90%;
        text-align: center;
        cursor: pointer;
        min-height: 150px;
    }

    .dropzone .dz-message {
        font-size: 16px;
        color: #666;
    }

    .dropzone .dz-preview .dz-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    </style>
@endpush

@push('scripts')
<script>
    Dropzone.autoDiscover = false;

    document.addEventListener("DOMContentLoaded", function () {
        const uploadUrl = "{{ route('admin.upload.image') }}";
        const form = document.getElementById("ccrt2")
        const submitBtn = document.querySelector("#submit-btn");
        if (!uploadUrl) {
            console.error("❌ Dropzone URL is empty.");
            return;
        }

        const dropzoneElement = document.querySelector("#dropzone");

        if (!dropzoneElement || !form) {
            console.error("❌ Dropzone or form element not found.");
            return;
        }

        const myDropzone = new Dropzone("#dropzone", {
            url: uploadUrl,
            paramName: "file",
            maxFilesize: 5,
            acceptedFiles: "image/*",
            addRemoveLinks: true,
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            success: function (file, response) {
                console.log("✅ Upload successful:", response);

                // Remove previous hidden input
                const oldInput = document.querySelector("input[name='image']");
                if (oldInput) oldInput.remove();

                // Inject new hidden input with image path
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "image";
                input.value = response.path; // ✅ "upload/xxxx.jpg"

                form.appendChild(input);

                console.log("✅ Injected hidden input with:", input.value);
                console.log("✅ Injected:", input);

                 submitBtn.disabled = false;
            },
            error: function (file, response) {
                console.error("❌ Upload failed:", response);
            }
        });
    });
</script>
@endpush
