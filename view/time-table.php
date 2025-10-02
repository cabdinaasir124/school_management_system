<!-- Time Table Management Page -->
<div class="page-wrapper">
  <div class="content container-fluid">

    <div class="page-header">
      <h3 class="page-title">Time Table Management</h3>
    </div>

    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Time Table List</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTimeTableModal">
          <i class="bi bi-plus-circle me-1"></i> Add Time Table
        </button>
      </div>

      <div style="margin-left: 30px;" class="d-flex justify-content-between">
    <div>
        <label for="filterClass" class="form-label">Filter by Class:</label>
        <select id="filterClass" class="form-select">
            <option value="">All Classes</option>
        </select>
    </div>
</div>

      <div class="card-body">
        <div class="table-responsive">
            <table id="timeTableTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Day</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Teacher</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody id="timeTableBody"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
<div class="modal fade" id="addTimeTableModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Add/Edit Time Table</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="timeTableForm">
          <input type="hidden" id="ttId">
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Day</label>
              <select id="ttDay" class="form-select" required>
                <option disabled selected>-- Select Day --</option>
                <option>Monday</option>
                <option>Tuesday</option>
                <option>Wednesday</option>
                <option>Thursday</option>
                <option>Friday</option>
                <option>Saturday</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label>Class</label>
              <select id="ttClass" class="form-select" required></select>
            </div>

            <div class="col-md-6 mb-3">
              <label>Subject</label>
              <select id="ttSubject" class="form-select" required></select>
            </div>

            <div class="col-md-6 mb-3">
              <label>Teacher</label>
              <select id="ttTeacher" class="form-select" required></select>
            </div>

            <div class="col-md-6 mb-3">
              <label>Start Time</label>
              <input type="time" id="ttStartTime" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>End Time</label>
              <input type="time" id="ttEndTime" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Status</label>
              <select id="ttStatus" class="form-select">
                <option value="Active" selected>Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="saveTimeTableBtn" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>


  </div>
</div>
