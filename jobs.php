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
    <title>Jobs | Liverpool Logistics</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #9bbaf0;
        }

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
            font-size: large;
            font-weight: 900;
            border-radius: 0 0 12px 12px;
            /* rounded bottom */
        }


        /* ================= PAGE WRAPPER ================= */
        .page-wrapper {
            margin-top: 80px;
            padding: 0 15px;
        }


        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
            padding: 10px;
            margin-bottom: 0;
        }

        /* LABEL ICONS */
        .label-icon {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
        }

        .label-icon.hazardous {
            color: #dc3545;
        }

        .label-icon.nonhazardous {
            color: #0dcaf0;
        }

        .label-icon.completed {
            color: #28a745;
        }

        .label-icon.outstanding {
            color: #ff9800;
        }

        /* ACTION BUTTONS */
        .btn-edit {
            background: #0d6efd;
            color: #fff;
            border: none;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
            border: none;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
        }

        .btn-complete {
            background: #198754;
            color: #fff;
            border: none;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
        }

        /* DESKTOP TABLE */
        .table-responsive {
            overflow-x: auto;
        }

        .table th,
        .table td {
            font-size: 13px;
            color: #000;
            font-weight: 400;
            padding: 6px 8px;
            vertical-align: middle;
            line-height: 1.2;
            white-space: nowrap;
        }

        /* Increase table row height */
        .table tbody tr {
            height: 50px;
            /* adjust as needed */
            vertical-align: middle;
            /* center-align content vertically */
        }

        /* Align text vertically for each cell */
        .table td,
        .table th {
            vertical-align: middle;
        }

        .table thead th {
            font-weight: 600;
            font-size: 14px;
            padding: 6px 8px;
        }

      
        .table td:last-child {
            /* Keep it default table-cell, no flex here */
            vertical-align: middle;
            /* center row vertically */
            padding: 6px 8px;
        }

        .table td:last-child .edit-delete-row {
            display: flex;
            /* flex for buttons */
            align-items: center;
            /* vertical center inside cell */
            gap: 5px;
        }


        .table td.status-cell .btn-complete {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            padding: 6px 8px;
            margin-top: 5px;
        }

        /* MOBILE CARDS */
        .job-row {
            display: none;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, .15);
            margin-bottom: 15px;
            padding: 15px;
        }

        .job-row .classification-status {
            display: flex;
            justify-content: space-between;
            margin: 10px 0 15px 0;
        }

        .job-row .mobile-actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .job-row .mobile-actions .btn-edit,
        .job-row .mobile-actions .btn-delete,
        .job-row .mobile-actions .btn-complete {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-size: 11px;
            padding: 4px 8px;
            white-space: nowrap;
        }
        .card.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.table th, .table td {
    white-space: nowrap; /* already set */
}
.table td:nth-child(8),
.table td:nth-child(9) {
    white-space: normal;
}



        /* RESPONSIVE BREAKPOINT */
        @media (max-width: 991px) {

            .card.table-responsive,
            table.table {
                display: none !important;
            }

            .job-row {
                display: block;
            }
        }

        /* CENTER NAV ITEMS ON MOBILE */
        @media (max-width: 991px) {
            .navbar .navbar-nav {
                text-align: center;
                /* Center text */
                margin: 0 auto;
                /* Center container */
                float: none !important;
                /* Remove float if any */
                display: flex !important;
                /* Flex layout */
                flex-direction: column;
                /* Stack vertically */
                align-items: center;
                /* Center items horizontally */
            }

            .navbar .nav-item {
                width: 100%;
                /* Optional: full width */
                margin: 5px 0;
                /* Spacing between items */
            }

            .navbar .nav-link {
                text-align: center;
                /* Center icon + text */
                width: auto;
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

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="images/logo.webp" width="34" class="me-2">Liverpool Logistics
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="sites.php"><i class="fa fa-map"></i> Sites</a></li>
                    <li class="nav-item"><a class="nav-link active" href="jobs.php"><i class="fa fa-briefcase"></i> Jobs</a></li>

                    <li class="nav-item"><a class="nav-link" href="vehicles.php"><i class="fa fa-truck"></i> Vehicles</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
<div class="container-fluid px-3 page-wrapper">

<div class="container-fluid px-0 mb-3">
    <div class="row align-items-center g-2">
        <div class="col-12 col-md-6">
            <h4 class="fw-bold mb-0 text-center text-md-start">
                Jobs Management
            </h4>
        </div>

        <div class="col-12 col-md-6">
            <div class="d-flex flex-column flex-sm-row justify-content-md-end gap-2">
                <button id="autoJobBtn" class="btn btn-warning">
                    <i class="fa fa-random"></i> Auto Generate Job
                </button>

                <button class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#addJobModal">
                    <i class="fa fa-plus"></i> Add New Job
                </button>
            </div>
        </div>
    </div>
</div>


        <!-- FILTERS -->
        <div class="row">
            <div class="col-md-3 mb-2">
                <select id="filterByStatus" class="form-select">
                    <option value="all">All Jobs</option>
                    <option value="1">Completed</option>
                    <option value="0">Outstanding</option>
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <select id="filterBySite" class="form-select">
                    <option value="all">All Sites</option>
                </select>
            </div>
            <div class="col-md-4 mb-2">
                <input id="searchBox" class="form-control" placeholder="Search jobs...">
            </div>
        </div>

        <!-- DESKTOP TABLE -->
        <div class="card p-3 table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Good</th>
                        <th>Qty</th>
                        <th>Weight (kg)</th>
                        <th>Size (m³)</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Vehicle ID</th>
                        <th>Classification</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="jobsTable"></tbody>
            </table>
        </div>

        <!-- MOBILE CARDS -->
        <div id="jobMobile"></div>

        <!-- ADD MODAL -->
        <div class="modal fade" id="addJobModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5> Add New Job</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addJobForm" class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Good Name</label>
                                <input type="text" name="good_name" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" name="good_weight" class="form-control" min="1" step="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Size (m³)</label>
                                <input type="number" name="good_size" class="form-control" min="1" step="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="good_quantity" class="form-control" min="1" step="1" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Classification</label>
                                <select name="classification" class="form-select">
                                    <option value="Non-Hazardous">Non-Hazardous</option>
                                    <option value="Hazardous">Hazardous</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="add_start_date" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" required>
                                <small class="text-danger d-none" id="addDateError"></small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Origin Site</label>
                                <select name="origin_site" id="startSite" class="form-select" required></select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Destination Site</label>
                                <select name="destination_site" id="endSite" class="form-select" required></select>
                            </div>
                            <div class="col-md-6">
    <label class="form-label">Vehicle Type</label>
    <select name="vehicle_id" id="vehicleType" class="form-select" required>
        <option value="">Select Vehicle Type</option>
    </select>
</div>


                            <div class="col-12 text-end">
                                <button class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- EDIT MODAL -->
        <div class="modal fade" id="editJobModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Edit Job</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editJobForm" class="row g-3">
                            <input type="hidden" name="job_id" id="edit_job_id">
                            <div class="col-md-6"><label class="form-label">Good Name</label>
                                <input type="text" name="good_name" id="edit_good_name" class="form-control">
                            </div>
                            <div class="col-md-3"><label class="form-label">Weight (kg)</label>
                                <input type="number" name="good_weight" id="edit_weight" class="form-control" min="1" step="1">
                            </div>
                            <div class="col-md-3"><label class="form-label">Size (m³)</label>
                                <input type="number" name="good_size" id="edit_size" class="form-control" min="1" step="1">
                            </div>
                            <div class="col-md-3"><label class="form-label">Quantity</label>
                                <input type="number" name="good_quantity" id="edit_qty" class="form-control" min="1" step="1">
                            </div>
                            <div class="col-md-3"><label class="form-label">Classification</label>
                                <select name="classification" id="edit_classification" class="form-select">
                                    <option value="Non-Hazardous">Non-Hazardous</option>
                                    <option value="Hazardous">Hazardous</option>
                                </select>
                            </div>
                            <div class="col-md-6"><label class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="edit_start" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" id="edit_end" class="form-control">
                                <small class="text-danger d-none" id="editDateError"></small>
                            </div>

                            <div class="col-md-6"><label class="form-label">Origin Site</label>
                                <select name="origin_site" id="edit_startSite" class="form-select"></select>
                            </div>
                            <div class="col-md-6"><label class="form-label">Destination Site</label>
                                <select name="destination_site" id="edit_endSite" class="form-select"></select>
                            </div>
                            <div class="col-md-6">
    <label class="form-label">Vehicle Type</label>
    <select name="vehicle_id" id="edit_vehicleType" class="form-select" required>
        <option value="">Select Vehicle Type</option>
    </select>
</div>

                            <input type="hidden" name="job_status" id="edit_job_status">



                            <div class="col-12 text-end">
                                <button class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- MARK COMPLETED MODAL -->
<div class="modal fade" id="markCompleteModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>
                    <i class="fa fa-check text-success"></i> Confirm Completion
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to mark this job as <b>Completed</b>?
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success" id="confirmMarkCompleted">
                    <i class="fa fa-check"></i> Yes, Mark Completed
                </button>
            </div>
        </div>
    </div>
</div>


        <!-- DELETE MODAL -->
        <div class="modal fade" id="deleteJobModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5><i class="fa fa-exclamation-triangle text-danger"></i> Confirm Delete</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this job?
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-danger" id="confirmDeleteJob"><i class="fa fa-trash"></i> Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- JS -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            let completeId = null;

            let deleteId = null;
            
        document.getElementById("autoJobBtn").addEventListener("click", function () {
    if (!confirm("Generate a random job?")) return;

    fetch("auto_generated_jobs.php")
        .then(res => res.json())
        .then(data => {
            alert(data);
            location.reload(); // refresh job table
        })
        .catch(err => {
            alert("Error generating job");
            console.error(err);
        });
});

            function loadSites() {
                $.getJSON("api/get_sites.php", data => {

                    $("#filterBySite, #startSite, #endSite, #edit_startSite, #edit_endSite").empty();

                    $("#filterBySite").append('<option value="all">All Sites</option>');
                    $("#startSite, #endSite, #edit_startSite, #edit_endSite")
                        .append('<option value="">Select Site</option>');

                    data.forEach(s => {
                        const opt = `<option value="${s.id}">${s.name}</option>`;
                        $("#filterBySite, #startSite, #endSite, #edit_startSite, #edit_endSite").append(opt);
                    });

                    syncDestination($("#startSite"), $("#endSite"));
                });
            }

         function loadVehicles() {
    $.getJSON("api/get_vehicles_dropdown.php", function(data) {
        $("#vehicleType, #edit_vehicleType")
            .empty()
            .append('<option value="">Select Vehicle</option>');

        data.forEach(v => {
            const opt = `
                <option value="${v.vehicle_id}">
                    Vehicle ${v.vehicle_id} - ${v.vehicle_type}
                </option>`;
            $("#vehicleType, #edit_vehicleType").append(opt);
        });
    });
}


            function loadJobs() {
                $.getJSON("api/get_jobs.php", {
                    status: $("#filterByStatus").val(),
                    site: $("#filterBySite").val(),
                    search: $("#searchBox").val()
                }, data => {
                    let t = '',
                        m = '';
                    data.forEach(j => {
                        const origin = j.origin_site_name || j.fromSite || '';
                        const destination = j.destination_site_name || j.toSite || '';
                        const jobStatus = parseInt(j.job_status);

                        // DESKTOP
                        t += `<tr>
<td>${j.job_id}</td>
<td>${j.good_name}</td>
<td>${j.good_quantity}</td>
<td>${j.good_weight}</td>
<td>${j.good_size}</td>
<td>${j.start_date}</td>
<td>${j.end_date}</td>
<td>${origin}</td>
<td>${destination}</td>
<td>${j.vehicle_id || ''}</td>

<td>${j.classification==='Hazardous'?'<span class="label-icon hazardous"><i class="fa fa-exclamation-triangle"></i> Hazardous</span>':'<span class="label-icon nonhazardous"><i class="fa fa-check-circle"></i> Non-Hazardous</span>'}</td>
<td class="status-cell">
${jobStatus===1?'<span class="label-icon completed"><i class="fa fa-check"></i> Completed</span>':''}
${jobStatus===0?`<button class="btn-complete mark" data-id="${j.job_id}"><i class="fa fa-check"></i> Mark As Completed</button>`:''}
</td>
<td>
<div class="edit-delete-row">
<button class="btn-edit edit action-btn" data-all='${JSON.stringify(j)}'><i class="fa fa-pen"></i> Edit</button>
<button class="btn-delete delete action-btn" data-id="${j.job_id}"><i class="fa fa-trash"></i> Delete</button>
</div>
</td>
</tr>`;





                        // MOBILE
                        m += `<div class="job-row">
<b>ID:</b> ${j.job_id}<br>
<b>Good:</b> ${j.good_name}<br>
<b>Qty:</b> ${j.good_quantity}<br>
<b>Weight:</b> ${j.good_weight} kg<br>
<b>Size:</b> ${j.good_size} m³<br>
<b>Start:</b> ${j.start_date}<br>
<b>End:</b> ${j.end_date}<br>
<b>Origin:</b> ${origin}<br>
<b>Destination:</b> ${destination}<br>
<b>Vehicle ID:</b> ${j.vehicle_id || 'N/A'}<br>


<div class="classification-status">
<div class="label-icon ${j.classification==='Hazardous'?'hazardous':'nonhazardous'}">
<i class="fa ${j.classification==='Hazardous'?'fa-exclamation-triangle':'fa-check-circle'}"></i> ${j.classification}
</div>
<div class="label-icon ${jobStatus===1?'completed':'outstanding'}">
<i class="fa ${jobStatus===1?'fa-check':'fa-clock'}"></i> ${jobStatus===1?'Completed':'Outstanding'}
</div>
</div>
<div class="mobile-actions">
${jobStatus===0?`<button class="btn-complete mark" data-id="${j.job_id}"><i class="fa fa-check"></i> Mark As Completed</button>`:''}
<button class="btn-edit edit action-btn" data-all='${JSON.stringify(j)}'><i class="fa fa-pen"></i> Edit</button>
<button class="btn-delete delete action-btn" data-id="${j.job_id}"><i class="fa fa-trash"></i> Delete</button>
</div>
</div>`;
                    });
                    $("#jobsTable").html(t);
                    $("#jobMobile").html(m);
                });
            }

            function syncDestination(fromSelect, toSelect) {
                const fromVal = fromSelect.val();

                // enable all options first
                toSelect.find("option").prop("disabled", false);

                if (!fromVal) return;

                // disable same site
                toSelect.find(`option[value="${fromVal}"]`).prop("disabled", true);

                // reset if currently invalid
                if (toSelect.val() === fromVal) {
                    toSelect.val("");
                }
            }

            function validateDates(start, end, errorEl) {
                errorEl.text("").addClass("d-none");

                if (!start || !end) return false;

                const s = new Date(start);
                const e = new Date(end);

                if (e <= s) {
                    errorEl.text("End date must be after start date.");
                    errorEl.removeClass("d-none");
                    return false;
                }
                return true;
            }

            function validatePositive(form, errorMsg = "Values must be positive.") {
                let valid = true;

                form.find("input[type='number']").each(function() {
                    if ($(this).val() < 0) {
                        valid = false;
                        $(this).addClass("is-invalid");
                    } else {
                        $(this).removeClass("is-invalid");
                    }
                });

                return valid;
            }


            $(document).ready(() => {
        

                loadSites();
                loadVehicles();
            // ================= DATE RESTRICTIONS =================

// ================= DATE RESTRICTIONS (LOCAL TIME SAFE) =================
const today = new Date();
const todayStr = today.getFullYear() + "-" +
    String(today.getMonth() + 1).padStart(2, "0") + "-" +
    String(today.getDate()).padStart(2, "0");

// tomorrow
const tomorrow = new Date(today);
tomorrow.setDate(today.getDate() + 1);
const tomorrowStr = tomorrow.getFullYear() + "-" +
    String(tomorrow.getMonth() + 1).padStart(2, "0") + "-" +
    String(tomorrow.getDate()).padStart(2, "0");

// Start date: today minimum
$("#add_start_date").attr("min", todayStr);

// End date: tomorrow minimum
$("[name='end_date']").attr("min", tomorrowStr);

// When start date changes
$("#add_start_date").on("change", function () {
    const startDate = $(this).val();
    const endInput = $("[name='end_date']");

    if (!startDate) return;

    const s = new Date(startDate);
    s.setDate(s.getDate() + 1);

    const minEnd =
        s.getFullYear() + "-" +
        String(s.getMonth() + 1).padStart(2, "0") + "-" +
        String(s.getDate()).padStart(2, "0");

    endInput.attr("min", minEnd);

    if (endInput.val() && endInput.val() < minEnd) {
        endInput.val("");
    }
});



                // ADD MODAL: Origin → Destination sync
                $("#startSite").on("change", function() {
                    syncDestination($("#startSite"), $("#endSite"));
                });
                loadJobs();



                $("#filterByStatus, #filterBySite").change(loadJobs);
                $("#searchBox").on('input', loadJobs);



                // ADD
                $("#addJobForm").submit(function(e) {
                    e.preventDefault();

                    const start = $(this).find("[name='start_date']").val();
                    const end = $(this).find("[name='end_date']").val();
                    //stop submission if invalid
                    if (!validateDates(start, end, $("#addDateError"))) return;
                    if (!validatePositive($(this))) return;

                    $.ajax({
                        url: "api/add_jobs.php",
                        type: "POST",
                        dataType: "json",
                        data: $(this).serialize(),
                        success: function() {
                            $("#addJobModal").modal("hide");
                            $("#addJobForm")[0].reset();
                            $("#addDateError").addClass("d-none");
                            loadJobs();
                        }
                    });
                });

                // UPDATE
                $("#editJobForm").submit(function(e) {
                    e.preventDefault();

                    const start = $("#edit_start").val();
                    const end = $("#edit_end").val();

                    if (!validateDates(start, end, $("#editDateError"))) return;
                    if (!validatePositive($(this))) return;

                    $.ajax({
                        url: "api/edit_jobs.php",
                        type: "POST",
                        dataType: "json",
                        data: $(this).serialize(),
                        success: function() {
                            $("#editJobModal").modal("hide");
                            $("#editDateError").addClass("d-none");
                            loadJobs();
                        }
                    });
                });



                // EDIT
                $(document).on('click', '.edit', function() {
                    const j = $(this).data('all');

                    // Fill text inputs
                    $("#edit_job_id").val(j.job_id);
                    $("#edit_good_name").val(j.good_name);
                    $("#edit_weight").val(j.good_weight);
                    $("#edit_size").val(j.good_size);
                    $("#edit_qty").val(j.good_quantity);
                    $("#edit_classification").val(j.classification);
                    $("#edit_start").val(j.start_date);
                    $("#edit_end").val(j.end_date);
                    $("#edit_vehicleType").val(j.vehicle_id || '');

                    // Restrict end date calendar
                    $("#edit_end").attr("min", j.start_date);
                    $("#edit_job_status").val(j.job_status);

                    

                   

                    // Populate sites first, then set selected
                    $.getJSON("api/get_sites.php", function(sites) {
                        $("#edit_startSite, #edit_endSite").empty().append('<option value="">Select Site</option>');
                        sites.forEach(s => {
                            const option = `<option value="${s.id}">${s.name}</option>`;
                            $("#edit_startSite, #edit_endSite").append(option);
                        });

                        // Use the correct property names from your job object
                        $("#edit_startSite").val(j.origin_site); // <--- was origin_site_id
                        $("#edit_endSite").val(j.destination_site); // <--- was destination_site_id
                    });

                    $.getJSON("api/get_sites.php", function(sites) {
                        $("#edit_startSite, #edit_endSite")
                            .empty()
                            .append('<option value="">Select Site</option>');

                        sites.forEach(s => {
                            const option = `<option value="${s.id}">${s.name}</option>`;
                            $("#edit_startSite, #edit_endSite").append(option);
                        });

                        // set selected values
                        $("#edit_startSite").val(j.origin_site);
                        $("#edit_endSite").val(j.destination_site);


                        syncDestination($("#edit_startSite"), $("#edit_endSite"));

                        $("#editJobModal").modal('show');
                    });

                });

                // EDIT MODAL: Origin → Destination sync
                $("#edit_startSite").on("change", function() {
                    syncDestination($("#edit_startSite"), $("#edit_endSite"));
                });



                // DELETE
                $(document).on('click', '.delete', function() {
                    deleteId = $(this).data('id');
                    $("#deleteJobModal").modal('show');
                });

                $("#confirmDeleteJob").click(function() {
                    $.ajax({
                        url: "api/delete_jobs.php",
                        type: "POST",
                        dataType: "json",
                        data: {
                            job_id: deleteId
                        },
                        success: function(res) {
                            if (res.success) {
                                $("#deleteJobModal").modal('hide');
                                loadJobs();
                            } else {
                                alert(res.message || "Delete failed");
                            }
                        }
                    });
                });



                // MARK COMPLETED
                // OPEN CONFIRM MODAL
$(document).on('click', '.mark', function() {
    completeId = $(this).data('id');
    $("#markCompleteModal").modal('show');
});

// CONFIRM MARK COMPLETED
$("#confirmMarkCompleted").click(function() {
    $.ajax({
        url: "api/mark_completed.php",
        type: "POST",
        dataType: "json",
        data: {
            job_id: completeId
        },
        success: function(res) {
            if (res.success) {
                $("#markCompleteModal").modal('hide');
                loadJobs();
            } else {
                alert(res.message || "Update failed");
            }
        }
    });
});

            });
        </script>
</div>
</body>

</html>