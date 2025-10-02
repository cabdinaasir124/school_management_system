<!-- ========== Your Existing Code ========== -->
<div class="page-wrapper">
  <div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col">
          <h3 class="page-title">Class Management</h3>
          <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
            <li class="breadcrumb-item active">Classes</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12">

        <!-- Class List Card -->
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Class List</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addClassModal">
              <i class="bi bi-plus-circle"></i> Add Class
            </button>
          </div>
          <div class="card-body">
            <div class="table-responsive">
             <table id="classTable" class="table table-bordered table-striped mb-0">
  <thead class="table-info">
    <tr>
      <th>#</th>
      <th>Class Name</th>
      <th>Level</th>
      <th>Section</th>
      <th>Max students</th>
      <th>Teacher</th>
      <th>Status</th>
      <th class="text-center">Actions</th>
    </tr>
  </thead>
  <tbody id="classTableBody"></tbody>
</table>

            </div>
          </div>
        </div>

        <!-- Add/Edit Modal -->
        <div class="modal fade" id="addClassModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <!-- Modal Header -->
              <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New Class</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>

              <!-- Modal Body -->
              <div class="modal-body">
                <form id="classForm">
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Class Name</label>
                    <input type="text" id="className" class="form-control" required>
                  </div>

                 <div class="mb-3">
                    <label class="form-label fw-semibold">Level</label>
                    <select id="classLevel" class="form-select" required>
                        <option value="">-- Select Level --</option>
                        <option value="Lower">Lower</option>
                        <option value="Primary">Primary</option>
                        <option value="Secondary">Secondary</option>
                    </select>
                    </div>


                  <div class="mb-3">
                    <label class="form-label fw-semibold">Section</label>
                    <input type="text" id="classSection" class="form-control">
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Capacity</label>
                    <input type="number" id="classCapacity" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Teacher</label>
                    <input type="text" id="classTeacher" class="form-control">
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select id="classStatus" class="form-select">
                      <option value="Active">Active</option>
                      <option value="Inactive">Inactive</option>
                    </select>
                  </div>
                </form>
              </div>

              <!-- Modal Footer -->
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="saveClassBtn" class="btn btn-primary">Save</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>


