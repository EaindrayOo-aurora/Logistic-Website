<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Vehicles | Liverpool Logistics</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #9bbaf0;
            margin: 0;
            color: #1f2937;
        }

        /* ================= NAVBAR LIKE INDEX.PHP ================= */
        .navbar {
            background: linear-gradient(90deg, #1d3557, #457b9d);
            box-shadow: 0 6px 20px rgba(0, 0, 0, .2);
        }

        .navbar .nav-link {
            color: #e5e7eb !important;
            font-weight: 500;
            padding: 8px 14px;
            transition: .3s ease;
        }

        .navbar .nav-link:hover {
            color: #fff !important;
        }

        .navbar .nav-link.active {
            color: #f59e0b !important;
            font-weight: 900;
            font-size: large;
            border-radius: 0 0 12px 12px;
            /* rounded bottom */
        }

        /* ================= PAGE WRAPPER ================= */
        .page-wrapper {
            margin-top: 80px;
            padding: 0 15px;
        }


        .filter-select {
            height: 38px;
            padding-top: 4px;
            padding-bottom: 4px;
            font-size: 14px;
        }

        #vehicleSearch {
            height: 40px;
        }


        .search-box {
            margin-bottom: 20px;
        }

        /* Fixed width search box on desktop/tablet */
        #vehicleSearch {
            max-width: 400px;
            width: 100%;
        }

        /* Mobile: full width */
        @media (max-width: 576px) {
            #vehicleSearch {
                max-width: 100%;
            }
        }


        .card-vehicle {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .1);
            margin-bottom: 15px;
            padding: 20px;
        }

        .card-vehicle h5 {
            margin-bottom: 10px;
        }

        .card-vehicle p {
            margin-bottom: 5px;
        }

        .card-actions .btn {
            margin-right: 10px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }

        .card-actions .btn i {
            margin-right: 5px;
        }

        .table th {
            font-weight: bold;
            font-size: 14px;
        }

        .table td {
            vertical-align: middle;
        }

        footer {
            text-align: center;
            margin: 40px 0 20px;
            color: #6c757d;
        }

        
        /* Responsive: show cards on mobile/tablet, table on desktop */
        @media (max-width: 991px) {
            #vehicleTableWrapper {
                display: none;
                /* hide table on mobile/tablet */
            }

            #vehicleCards {
                display: flex;
                flex-direction: column;
                gap: 15px;
                padding: 0 10px;
                /* horizontal space from edges */
            }

            #vehicleCards>.card-vehicle {
                width: 100%;
                box-sizing: border-box;
            }
        }

        @media (min-width: 992px) {
            #vehicleCards {
                display: none;
            }

            /* hide cards on desktop */
            #vehicleTableWrapper {
                display: block;
            }
        }

        @media (min-width: 992px) {
            .navbar {
                position: fixed;
                top: 0;
                width: 100%;
                z-index: 1030;
            }

            body {
                padding-top: 70px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="images/logo.webp" width="34" class="me-2">Liverpool Logistics</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="sites.php"><i class="fa fa-map"></i> Sites</a></li>
                    <li class="nav-item"><a class="nav-link" href="jobs.php"><i class="fa fa-briefcase"></i> Jobs</a></li>
                    <li class="nav-item"><a class="nav-link active" href="vehicles.php"><i class="fa fa-truck"></i> Vehicles</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="page-wrapper mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold">Vehicles Management</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
                <i class="fa fa-plus"></i> Add New Vehicle
            </button>
        </div>
        <div class="row g-2 mb-3 align-items-stretch">


            <div class="col-lg-3 col-md-3 d-flex align-items-center">
                <select id="filterSite" class="form-select filter-select">
                    <option value="">All Sites</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-3 d-flex align-items-center">
                <select id="filterType" class="form-select filter-select">
                    <option value="">All Vehicle Types</option>
                </select>
            </div>

            <div class="col-lg-5 col-md-6 d-flex align-items-center">
                <input type="text" id="vehicleSearch"
                    class="form-control"
                    placeholder="Search vehicles...">
            </div>
        </div>


        <!-- Desktop table -->
        <div class="card p-3 mb-3" id="vehicleTableWrapper">
            <table class="table table-hover" id="vehicleTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Home Site</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- AJAX will fill data -->
                </tbody>
            </table>
        </div>

        <!-- Mobile/tablet cards -->
        <div class="row" id="vehicleCards">
            <!-- AJAX will fill cards -->
        </div>
    </div>

    <footer>© 2025 Liverpool Logistics</footer>

    <!-- ADD MODAL -->
    <div class="modal fade" id="addVehicleModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addVehicleForm">
                    <div class="modal-header">
                        <h5><i class="fa fa-plus"></i> Add New Vehicle</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">

                        <div class="mb-2">
                            <label>Vehicle Type</label>
                            <select class="form-select" name="vehicle_type" id="vehicleTypeSelect" required></select>
                        </div>
                        <div class="mb-2">
                            <label>Home Site</label>
                            <select class="form-select" name="home_site" id="homeSiteSelect" required></select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="editVehicleModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editVehicleForm">
                    <input type="hidden" name="vehicle_id_db" id="edit_vehicle_id_db">
                    <div class="modal-header">
                        <h5><i class="fa fa-pen"></i> Edit Vehicle</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">

                        <div class="mb-2">
                            <label>Vehicle Type</label>
                            <select class="form-select" name="vehicle_type" id="editVehicleType" required></select>
                        </div>
                        <div class="mb-2">
                            <label>Home Site</label>
                            <select class="form-select" name="home_site" id="editHomeSite" required></select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div class="modal fade" id="deleteVehicleModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5><i class="fa fa-exclamation-triangle text-danger"></i> Confirm Delete</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this vehicle?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" id="confirmDeleteVehicle"><i class="fa fa-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewVehicleModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5><i class="fa fa-eye"></i> Vehicle Details</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><b>Vehicle ID:</b> <span id="viewVehicleId"></span></p>
        <p><b>Vehicle Type:</b> <span id="viewVehicleType"></span></p>
        <p><b>Maximum Weight:</b> <span id="viewVehicleWeight"></span> kg</p>
        <p><b>Maximum Space:</b> <span id="viewVehicleSpace"></span> m </p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let deleteId = null;

        // Load dropdowns
        function loadDropdowns() {
            // Vehicle Types
            $.getJSON("api/get_vehicle_types.php", function(data) {
                $("#vehicleTypeSelect,#editVehicleType,#filterType")
                    .empty()
                    .append('<option value="">Select Vehicle Types</option>');

                data.forEach(t => {
                    $("#vehicleTypeSelect,#editVehicleType,#filterType")
                        .append(`<option value="${t.id}">${t.name}</option>`);
                });
            });

            // Sites
            $.getJSON("api/get_sites.php", function(data) {
                $("#homeSiteSelect,#editHomeSite,#filterSite")
                    .empty()
                    .append('<option value="">Select Home Sites</option>');

                data.forEach(s => {
                    $("#homeSiteSelect,#editHomeSite,#filterSite")
                        .append(`<option value="${s.id}">${s.name}</option>`);
                });
            });
        }


        // Load vehicles
        function loadVehicles() {
            const search = $("#vehicleSearch").val().toLowerCase();
            const filterSite = $("#filterSite").val();
            const filterType = $("#filterType").val();

            $.getJSON("api/get_vehicle.php", function(data) {
                let htmlTable = '',
                    htmlCards = '';

                data.forEach(v => {

                    if (
                        (search === '' ||
                            v.vehicle_id.toString().includes(search) ||
                            v.type_name.toLowerCase().includes(search) ||
                            v.site_name.toLowerCase().includes(search)) &&
                        (filterSite === '' || v.home_site == filterSite) &&
                        (filterType === '' || v.vehicle_type == filterType)
                    ) {

                        htmlTable += `
<tr>
<td>${v.vehicle_id}</td>
<td>${v.type_name}</td>
<td>${v.site_name}</td>
<td class="text-end">
<button class="btn btn-info btn-sm view"
 data-id="${v.vehicle_id}">
<i class="fa fa-eye"></i> View</button>

<button class="btn btn-primary btn-sm edit"
 data-id="${v.vehicle_id}"
 data-type="${v.vehicle_type}"
 data-site="${v.home_site}">
<i class="fa fa-pen"></i> Edit</button>

<button class="btn btn-danger btn-sm delete"
 data-id="${v.vehicle_id}">
<i class="fa fa-trash"></i> Delete</button>
</td>

</tr>`;

                        htmlCards += `
<div class="card-vehicle col-12">
<div><b>ID:</b> ${v.vehicle_id}</div>
<div><b>Type:</b> ${v.type_name}</div>
<div><b>Home Site:</b> ${v.site_name}</div>
<div class="d-flex gap-2 mt-2">
   <button class="btn btn-info btn-sm view"
      data-id="${v.vehicle_id}">
      <i class="fa fa-eye"></i> View
    </button>

    <button class="btn btn-primary btn-sm edit"
      data-id="${v.vehicle_id}"
      data-type="${v.vehicle_type}"
      data-site="${v.home_site}">
      <i class="fa fa-pen"></i> Edit
    </button>

    <button class="btn btn-danger btn-sm delete"
      data-id="${v.vehicle_id}">
      <i class="fa fa-trash"></i> Delete
    </button>
</div>
</div>`;
                    }
                });
                //update the DOM dynamically
                $("#vehicleTable tbody").html(htmlTable);
                $("#vehicleCards").html(htmlCards);
            });
        }
        $("#filterSite, #filterType").on("change", loadVehicles);
        $("#vehicleSearch").on("keyup", loadVehicles);


        // Search
        $("#vehicleSearch").on("keyup", loadVehicles);

        // Add vehicle
        $("#addVehicleForm").submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: "api/add_vehicle.php",
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        $("#addVehicleModal").modal("hide");
                        $("#addVehicleForm")[0].reset();
                        loadVehicles();
                    } else {
                        alert(res.message || "Add failed");
                    }
                }
            });
        });

        // Edit vehicle
        $(document).on("click", ".edit", function() {
            let v = $(this).data();
            $("#edit_vehicle_id_db").val(v.id);
            $("#editVehicleType").val(v.type);
            $("#editHomeSite").val(v.site);
            $("#editVehicleModal").modal("show");
        });

        $("#editVehicleForm").submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: "api/edit_vehicle.php",
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        $("#editVehicleModal").modal("hide");
                        loadVehicles();
                    } else {
                        alert(res.message || "Update failed");
                    }
                }
            });
        });


        // Delete vehicle
        $(document).on("click", ".delete", function() {
            deleteId = $(this).data("id");
            $("#deleteVehicleModal").modal("show");
        });

        $("#confirmDeleteVehicle").click(function() {
            $.ajax({
                url: "api/delete_vehicle.php",
                type: "POST",
                dataType: "json",
                data: {
                    id: deleteId
                },
                success: function(res) {
                    if (res.success) {
                        $("#deleteVehicleModal").modal("hide");
                        loadVehicles();
                    } else {
                        alert(res.message || "Delete failed");
                    }
                }
            });
        });

        $(document).on("click", ".view", function () {
    const id = $(this).data("id");

    $.getJSON("api/get_vehicle_details.php", { id }, function (v) {
        $("#viewVehicleId").text(v.vehicle_id);
        $("#viewVehicleType").text(v.name);
        $("#viewVehicleWeight").text(v.max_weight);
        $("#viewVehicleSpace").text(v.max_space);

        $("#viewVehicleModal").modal("show");
    });
});

        // Initial load
        $(document).ready(function() {
            loadDropdowns();
            loadVehicles();
        });
    </script>

</body>

</html>