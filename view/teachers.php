<!-- ========== Teachers Management ========== -->
<div class="page-wrapper">
  <div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col">
          <h3 class="page-title">Teachers Management</h3>
          <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Teachers</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12">

        <!-- Teacher List Card -->
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Teacher List</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
              <i class="bi bi-plus-circle"></i> Add Teacher
            </button>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table id="teacherTable" class="table table-bordered table-striped mb-0">
                <thead class="table-info">
                  <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Specialization</th>
                    <th>Qualification</th>
                    <th>Salary ($)</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody id="teacherTableBody">
                   <!-- Dynamic rows will go here -->
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Add/Edit Modal -->
        <div class="modal fade" id="addTeacherModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <!-- Modal Header -->
              <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New Teacher</h5>
                <button type="button" class="btn-close btn-close-black" data-bs-dismiss="modal"></button>
              </div>

              <!-- Modal Body -->
              <div class="modal-body">
                <form id="teacherForm">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Full Name</label>
                      <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Email</label>
                      <input type="email" name="email" class="form-control" required>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Phone</label>
                      <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Gender</label>
                      <select name="gender" class="form-select" required>
                        <option value="">-- Select Gender --</option>
                        <option>Male</option>
                        <option>Female</option>
                        <!-- <option>Other</option> -->
                      </select>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Date of Birth</label>
                      <input type="date" name="date_of_birth" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Specialization</label>
                      <input type="text" name="specialization" class="form-control" placeholder="Math, Science, etc.">
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Qualification</label>
                      <input type="text" name="qualification" class="form-control" placeholder="B.Ed, M.Sc, PhD">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label">Salary ($)</label>
                      <input type="number" step="0.01" name="salary" class="form-control" required>
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"></textarea>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive</option>
                    </select>
                  </div>
                </form>
              </div>

              <!-- Modal Footer -->
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="saveTeacherBtn" class="btn btn-primary">Save</button>
              </div>

            </div>
          </div>
        </div>
        <!-- /Add/Edit Modal -->

      </div>
    </div>
  </div>
</div>
<!-- /Page Wrapper -->
