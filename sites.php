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
  <title>Sites | Liverpool Logistics</title>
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


    /* PAGE WRAPPER */
    .page-wrapper {
      margin-top: 80px;
      padding: 0 15px;
    }


    .search-box {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      /* vertically center if needed */
    }

    #searchBox {
      height: 40px;
      /* match filter height */
      margin-top: 4px;
      /* lower a bit */
    }

    /* Mobile: full width */
    @media (max-width: 576px) {
      #searchBox {
        max-width: 100%;
      }
    }


    .card-site {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, .1);
      margin-bottom: 15px;
      padding: 20px;
    }

    .card-site h5 {
      margin-bottom: 10px;
    }

    .card-site p {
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
      color: #6c757d;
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
      #sitesTable {
        display: none;
      }

      #sitesContainer {
        display: flex;
        flex-wrap: wrap;
      }
    }

    @media (min-width: 992px) {
      #sitesContainer {
        display: none;
      }
    }

    /* Desktop table */
    @media (max-width: 991px) {

      #sitesTable,
      #sitesTableWrapper {
        display: none;
      }

      #sitesContainer {
        display: flex;
        flex-wrap: wrap;
      }
    }

    @media (min-width: 992px) {
      #sitesContainer {
        display: none;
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
          <li class="nav-item"><a class="nav-link active" href="sites.php"><i class="fa fa-map"></i> Sites</a></li>
          <li class="nav-item"><a class="nav-link" href="jobs.php"><i class="fa fa-briefcase"></i> Jobs</a></li>
          <li class="nav-item"><a class="nav-link" href="vehicles.php"><i class="fa fa-truck"></i> Vehicles</a></li>
          <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fa fa-user"></i> Profile</a></li>

          <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="page-wrapper mx-auto">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold">Sites Management</h3>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSiteModal">
        <i class="fa fa-plus"></i> Add New Site
      </button>
    </div>

    <div class="row g-2 mb-3 align-items-center">

      <div class="col-lg-3 col-md-4">
        <select id="siteFilter" class="form-select">
          <option value="">All Sites</option>
        </select>
      </div>


      <div class="col-lg-5 col-md-6">
        <input type="text" id="searchBox" class="form-control" placeholder="Search sites...">
      </div>
    </div>


    <!-- Desktop table -->
    <div class="card p-3 mb-3" id="sitesTableWrapper">
      <table class="table table-hover" id="sitesTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Site Name</th>
            <th>Address</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- AJAX will fill data -->
        </tbody>
      </table>
    </div>

    <!-- Mobile/tablet cards -->
    <div class="row" id="sitesContainer">
      <!-- AJAX will fill cards -->
    </div>
  </div>

  <footer>© 2025 Liverpool Logistics</footer>

  <!-- Add Site Modal -->
  <div class="modal fade" id="addSiteModal" tabindex="-1" aria-labelledby="addSiteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add New Site</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="addSiteForm">
            <div class="mb-3">
              <label for="addSiteName" class="form-label">Site Name</label>
              <input type="text" class="form-control" id="addSiteName" required>
            </div>
            <div class="mb-3">
              <label for="addSiteAddress" class="form-label">Site Address</label>
              <input type="text" class="form-control" id="addSiteAddress" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="addSiteBtn">Add Site</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Site Modal -->
  <div class="modal fade" id="editSiteModal" tabindex="-1" aria-labelledby="editSiteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Site</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="editSiteForm">
            <div class="mb-3">
              <label for="editSiteId" class="form-label">Site Id</label>
              <input type="text" class="form-control" id="editSiteId" readonly>
            </div>
            <div class="mb-3">
              <label for="editSiteName" class="form-label">Site Name</label>
              <input type="text" class="form-control" id="editSiteName" required>
            </div>
            <div class="mb-3">
              <label for="editSiteAddress" class="form-label">Site Address</label>
              <input type="text" class="form-control" id="editSiteAddress" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="saveChangesBtn">Save Changes</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Delete Site Modal -->
  <div class="modal fade" id="deleteSiteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5><i class="fa fa-exclamation-triangle text-danger"></i> Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete this site?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
            <i class="fa fa-trash"></i> Delete
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    function fetchSites() {
      $.getJSON('api/get_sites.php', function(data) {


        // Desktop table
        let tableHTML = '';
        if (data.length) {
          data.forEach(s => {
            tableHTML += `
        <tr>
          <td>${s.id}</td>
          <td>${s.name}</td>
          <td>${s.address}</td>
          <td class="text-end">
            <button class="btn btn-primary btn-sm edit_site" data-id="${s.id}" data-name="${s.name}" data-address="${s.address}">
              <i class="fa fa-pen"></i> Edit
            </button>
            <button class="btn btn-danger btn-sm delete_site" data-id="${s.id}">
              <i class="fa fa-trash"></i> Delete
            </button>
          </td>
        </tr>`;
          });
        } else {
          tableHTML = '<tr><td colspan="4" class="text-center">No data</td></tr>';
        }
        $('#sitesTable tbody').html(tableHTML);

     
        // Mobile/tablet cards
        let cards = '';
        if (data.length) {
          data.forEach(s => {
            cards += `
    <div class="col-12 col-md-6">
      <div class="card-site">
        <div><strong>ID:</strong> ${s.id}</div>
        <div><strong>Site Name:</strong> ${s.name}</div>
        <div><strong>Address:</strong> ${s.address}</div>
        <div class="d-flex justify-content-start mt-2 gap-2">
          <button class="btn btn-primary btn-sm edit_site" data-id="${s.id}" data-name="${s.name}" data-address="${s.address}">
            <i class="fa fa-pen"></i> Edit
          </button>
          <button class="btn btn-danger btn-sm delete_site" data-id="${s.id}">
            <i class="fa fa-trash"></i> Delete
          </button>
        </div>
      </div>
    </div>`;
          });
        } else {
          cards = '<div class="col-12 text-center">No data</div>';
        }
        $('#sitesContainer').html(cards);
        // Populate site filter (unique names)
        let siteOptions = '<option value="">All Sites</option>';
        //remove duplicate 
        const siteNames = [...new Set(data.map(s => s.name))];

        siteNames.forEach(name => {
          siteOptions += `<option value="${name}">${name}</option>`;
        });

        $('#siteFilter').html(siteOptions);
      });
    }

    fetchSites();

    function applyFilters() {
      const search = $('#searchBox').val().toLowerCase();
      const site = $('#siteFilter').val().toLowerCase();

      // TABLE
      $("#sitesTable tbody tr").each(function() {
        const text = $(this).text().toLowerCase();
        const matchSearch = text.includes(search);
        const matchSite = !site || text.includes(site);
        $(this).toggle(matchSearch && matchSite);
      });

      // CARDS
      $(".card-site").each(function() {
        const text = $(this).text().toLowerCase();
        const matchSearch = text.includes(search);
        const matchSite = !site || text.includes(site);
        $(this).parent().toggle(matchSearch && matchSite);
      });
    }

    $('#searchBox').on('keyup', applyFilters);
    $('#siteFilter').on('change', applyFilters);
    // Add
    $('#addSiteBtn').click(() => {
      const name = $('#addSiteName').val().trim();
      const address = $('#addSiteAddress').val().trim();
      if (!name || !address) {
        alert('All fields required');
        return;
      }

      $.post('api/add_sites.php', {
        name,
        address
      }, res => {
        if (res.success) {
          $('#addSiteModal').modal('hide');
          $('#addSiteName,#addSiteAddress').val('');
          fetchSites();
        } else alert(res.message);
      }, 'json');
    });

    // Edit
    $(document).on('click', '.edit_site', function() {
      $('#editSiteId').val($(this).data('id'));
      $('#editSiteName').val($(this).data('name'));
      $('#editSiteAddress').val($(this).data('address'));
      $('#editSiteModal').modal('show');
    });

    $('#saveChangesBtn').click(() => {
      $.post('api/edit_sites.php', {
        siteId: $('#editSiteId').val(),
        siteName: $('#editSiteName').val(),
        siteAddress: $('#editSiteAddress').val()
      }, res => {
        if (res.success) {
          $('#editSiteModal').modal('hide');
          fetchSites();
        } else alert(res.message);
      }, 'json');
    });

    // Delete
    $(document).on('click', '.delete_site', function() {
      $('#confirmDeleteBtn').data('id', $(this).data('id'));
      $('#deleteSiteModal').modal('show');
    });

    $('#confirmDeleteBtn').click(function() {
      $.post('api/delete_sites.php', {
        siteId: $(this).data('id')
      }, res => {
        if (res.success) {
          $('#deleteSiteModal').modal('hide');
          fetchSites();
        } else alert(res.message);
      }, 'json');
    });
  </script>
</body>

</html>