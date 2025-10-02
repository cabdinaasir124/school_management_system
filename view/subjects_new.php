<!-- ========== Subjects Management ========== -->
<div class="page-wrapper">
  <div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col">
          <h3 class="page-title">Subjects Management</h3>
          <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">Subjects</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12">

        <!-- Subject List Card -->
        <div class="card shadow-sm">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Subject List</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
              <i class="bi bi-plus-circle me-1"></i> Add Subject
            </button>
          </div>
          <div class="card-body">
            <div class="table-responsive">
<table id="subjectTable" class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>Subject Name</th>
                    <th>Code</th>
                    <th>Class</th>
                    <th>Teacher</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>
               <tbody id="subjectTableBody">
                  <!-- Dynamic rows will be appended here via JS -->
               </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- /Subject List Card -->

        <!-- Add/Edit Modal -->
        <div class="modal fade" id="addSubjectModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">

              <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Add New Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <form id="subjectForm">
                  <div class="mb-3">
                    <label class="form-label">Subject Name</label>
                    <input type="text" id="subjectName" class="form-control" placeholder="Enter subject name" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Subject Code</label>
                    <input type="text" id="subjectCode" class="form-control" placeholder="Auto generated" readonly>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Class</label>
                    <select id="subjectClass" class="form-select" required>
                      <option selected disabled>-- Select Class --</option>
                    </select>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Teacher</label>
                    <select id="subjectTeacher" class="form-select" required>
                      <option selected disabled>-- Select Teacher --</option>
                    </select>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select id="subjectStatus" class="form-select">
                      <option value="Active" selected>Active</option>
                      <option value="Inactive">Inactive</option>
                    </select>
                  </div>
                </form>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="saveSubjectBtn" class="btn btn-primary">Save</button>
              </div>

            </div>
          </div>
        </div>


      </div>
    </div>
  </div>
</div>
<!-- /Page Wrapper -->
