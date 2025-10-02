<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student - School Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    .form-label {
      font-weight: 500;
    }
  </style>
</head>
<body>
<div class="page-wrapper">
            <div class="content container-fluid">

<div class="container mt-4">
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary"><i class="fas fa-user-plus me-2"></i> Add New Student</h2>
    <a href="student_list.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back to List</a>
  </div>

  <!-- Student Form Card -->
  <div class="card">
    <div class="card-body">
      <form action="save_student.php" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
          
          <!-- Student Name -->
          <div class="col-md-6">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>

          <!-- Roll No -->
          <div class="col-md-6">
            <label for="roll" class="form-label">Roll No</label>
            <input type="text" class="form-control" id="roll" name="roll" required>
          </div>

          <!-- Class -->
          <div class="col-md-6">
            <label for="class" class="form-label">Class</label>
            <select class="form-select" id="class" name="class" required>
              <option value="">Select Class</option>
              <option value="Grade 9">Grade 9</option>
              <option value="Grade 10">Grade 10</option>
              <option value="Grade 11">Grade 11</option>
              <option value="Grade 12">Grade 12</option>
            </select>
          </div>

          <!-- Email -->
          <div class="col-md-6">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>

          <!-- Phone -->
          <div class="col-md-6">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="text" class="form-control" id="phone" name="phone" required>
          </div>

          <!-- DOB -->
          <div class="col-md-6">
            <label for="dob" class="form-label">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob">
          </div>

          <!-- Gender -->
          <div class="col-md-6">
            <label for="gender" class="form-label">Gender</label>
            <select class="form-select" id="gender" name="gender">
              <option value="">Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <!-- Address -->
          <div class="col-md-6">
            <label for="address" class="form-label">Address</label>
            <textarea class="form-control" id="address" name="address" rows="1"></textarea>
          </div>

          <!-- Parent/Guardian Name -->
          <div class="col-md-6">
            <label for="parent" class="form-label">Parent/Guardian Name</label>
            <input type="text" class="form-control" id="parent" name="parent">
          </div>

          <!-- Parent Phone -->
          <div class="col-md-6">
            <label for="parent_phone" class="form-label">Parent/Guardian Phone</label>
            <input type="text" class="form-control" id="parent_phone" name="parent_phone">
          </div>

          <!-- Photo Upload -->
          <div class="col-md-6">
            <label for="photo" class="form-label">Upload Photo</label>
            <input type="file" class="form-control" id="photo" name="photo">
          </div>
        </div>

        <!-- Submit -->
        <div class="mt-4">
          <button type="submit" class="btn btn-success px-4"><i class="fas fa-save me-1"></i> Save Student</button>
          <button type="reset" class="btn btn-outline-secondary px-4"><i class="fas fa-undo me-1"></i> Reset</button>
        </div>
      </form>
    </div>
  </div>
</div>
</div>
</div>
</body>
</html>
