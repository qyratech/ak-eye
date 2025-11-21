<?php
include("connection.php");
include("header.php");

// ===== ADD PATIENT =====
if (isset($_POST['add_patient'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $how_to_know = mysqli_real_escape_string($conn, $_POST['how_to_know']);
  $d1 = mysqli_real_escape_string($conn, $_POST['disease1']);
  $d2 = mysqli_real_escape_string($conn, $_POST['disease2']);
  $d3 = mysqli_real_escape_string($conn, $_POST['disease3']);
  $d4 = mysqli_real_escape_string($conn, $_POST['disease4']);
  $d5 = mysqli_real_escape_string($conn, $_POST['disease5']);

  $sql = "INSERT INTO patients (name, phone, address, how_to_know, disease1, disease2, disease3, disease4, disease5)
          VALUES ('$name','$phone','$address','$how_to_know','$d1','$d2','$d3','$d4','$d5')";
  mysqli_query($conn, $sql);
  echo "<script>alert('Patient added successfully!');window.location='patients.php';</script>";
  exit;
}

// ===== SEARCH PATIENT =====
$search_query = '';
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search_val = mysqli_real_escape_string($conn, $_GET['search']);
    $search_query = "WHERE name LIKE '%$search_val%' OR phone LIKE '%$search_val%'";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Patients</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
.main-content { margin-left: 280px; margin-top: 90px; padding: 30px; background: #ffffff; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); max-height: calc(100vh - 120px); overflow-y: auto; }
.action-icons a { margin-right: 8px; }
</style>
</head>
<body>
<div class="main-content">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-semibold text-primary"><i class="bi bi-person-lines-fill me-2"></i>Patient List</h4>
      <div>
        <form class="d-flex mb-2" method="GET">
          <input class="form-control me-2" type="search" name="search" placeholder="Search by Name or Phone" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
          <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Search</button>
        </form>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPatientModal">
          <i class="bi bi-plus-circle me-2"></i>Add Patient
        </button>
      </div>
    </div>

    <!-- PATIENT TABLE -->
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <table class="table table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>ID</th><th>Name</th><th>Phone</th><th>Address</th><th>How to Know</th>
              <th>Diseases</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $query = mysqli_query($conn, "SELECT * FROM patients $search_query ORDER BY patient_id DESC");
          if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
              $diseases = array_filter([$row['disease1'],$row['disease2'],$row['disease3'],$row['disease4'],$row['disease5']]);
              echo "<tr>
                <td>{$row['patient_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['address']}</td>
                <td>{$row['how_to_know']}</td>
                <td>".htmlspecialchars(implode(', ', $diseases))."</td>
                <td class='action-icons'>
                  <a href='bills.php?action=create&pid={$row['patient_id']}' class='btn btn-sm btn-success'>
                    <i class='bi bi-receipt'></i> Create Bill
                  </a>
                  <a href='prescription_billing.php?pid={$row['patient_id']}' class='btn btn-sm btn-primary'>
                    <i class='bi bi-capsule'></i> Prescription
                  </a>
                  
                </td>
              </tr>";
            }
          } else {
            echo "<tr><td colspan='7' class='text-center text-muted'>No patients found.</td></tr>";
          }
          ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- ADD PATIENT MODAL -->
<div class="modal fade" id="addPatientModal" tabindex="-1" aria-labelledby="addPatientLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i>Add New Patient</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" required></div>
          <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" required></textarea></div>
          <div class="col-md-6">
            <label class="form-label">How did they know about us?</label>
            <select name="how_to_know" class="form-select" required>
              <option value="">-- Select Option --</option>
              <option>Friend / Relative</option>
              <option>Social Media</option>
              <option>Advertisement</option>
              <option>Google Search</option>
              <option>Walk-in</option>
              <option>Others</option>
            </select>
          </div>
          <div class="col-md-6"><label>Disease 1</label><input name="disease1" class="form-control"></div>
          <div class="col-md-4"><label>Disease 2</label><input name="disease2" class="form-control"></div>
          <div class="col-md-4"><label>Disease 3</label><input name="disease3" class="form-control"></div>
          <div class="col-md-6"><label>Disease 4</label><input name="disease4" class="form-control"></div>
          <div class="col-md-6"><label>Disease 5</label><input name="disease5" class="form-control"></div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_patient" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
