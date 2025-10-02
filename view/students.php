<div class="page-wrapper">
  <div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col">
          <h3 class="page-title">Student Management</h3>
          <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
            <li class="breadcrumb-item active">Students</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12">

        <!-- Student List Card -->
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Student List</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
              <i class="bi bi-plus-circle"></i> Add Student
            </button>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table id="studentTable" class="table table-bordered table-striped mb-0">
                <thead class="table-info">
                  <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Roll No</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody id="studentTableBody">
                  <!-- PHP loop for students goes here -->
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Add/Edit Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Add / Edit Student</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="studentForm" enctype="multipart/form-data">
          <input type="hidden" id="studentId" name="id">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" id="studentName" name="studentName" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Class</label>
              <select id="studentClass" name="class" class="form-select" required>
                <option value="">-- Select Class --</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Roll No</label>
              <input type="text" id="studentRoll" name="roll_no" class="form-control" readonly>
            </div>

            <div class="col-md-4">
              <label class="form-label">Date of Birth</label>
              <input type="date" id="studentDob" name="dob" class="form-control">
            </div>

            <div class="col-md-4">
              <label class="form-label">Gender</label>
              <select id="studentGender" name="gender" class="form-select">
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Email (login)</label>
              <input type="email" id="studentEmail" name="email" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input type="text" id="studentPhone" name="phone" class="form-control">
            </div>

            <div class="col-md-12">
              <label class="form-label">Address</label>
              <textarea id="studentAddress" name="address" class="form-control" rows="2"></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">Guardian / Parent Name</label>
              <input type="text" id="studentGuardian" name="guardian_name" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Guardian Phone</label>
              <input type="text" id="studentGuardianPhone" name="guardian_phone" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Admission Date</label>
              <input type="date" id="studentAdmissionDate" name="admission_date" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">National ID / Reg No</label>
              <input type="text" id="studentNationalID" name="national_id" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Photo</label>
              <input type="file" id="studentPhoto" name="photo" class="form-control" accept="image/*">
              <img id="studentPhotoPreview" src="../../uploads/students/default.png" width="100" class="mt-2 rounded-circle">
            </div>

            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select id="studentStatus" name="status" class="form-select">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>

            <!-- Auto Credentials -->
            <div class="col-12">
              <div class="border rounded p-3 bg-light">
                <h6>Login Credentials (auto)</h6>
                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" id="studentUsername" name="username" class="form-control" readonly>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="text" id="studentPassword" name="password" class="form-control" value="1234" readonly>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="saveStudentBtn" class="btn btn-primary">Save</button>
      </div>

    </div>
  </div>
</div>

<!-- View Student Modal -->
<div class="modal fade" id="viewStudentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Student Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="viewStudentPhoto" src="../../uploads/students/default.png" class="img-thumbnail rounded-circle mb-3" style="width:150px;height:150px;">
        <table class="table table-bordered table-striped">
          <tbody id="viewStudentBody"></tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


      </div>
    </div>

  </div>
</div>

