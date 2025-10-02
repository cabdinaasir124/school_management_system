$(function () {

    let studentTable;

    // =========================
    // Sync username with email
    // =========================
    $('#studentEmail').on('input', function () {
        $('#studentUsername').val($(this).val().trim());
    });

    // =========================
    // Load Classes
    // =========================
    const loadClasses = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/student_api.php',
            type: 'POST',
            data: { action: 'fetch_classes' },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    let options = '<option value="">-- Select Class --</option>';
                    res.data.forEach(cls => {
                        options += `<option value="${cls.name}">${cls.name}</option>`;
                    });
                    $('#studentClass').html(options);
                }
            }
        });
    };
    loadClasses();

    // =========================
    // Load Student Table
    // =========================
    const loadStudentTable = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/student_api.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    let html = '';
                    res.data.forEach((stu, index) => {
                        html += `
<tr>
<td>${index + 1}</td>
<td><img src="/qoryooley_school/uploads/students/${stu.photo || 'default.png'}" class="rounded-circle" width="40"></td>
<td>${stu.full_name}</td>
<td>${stu.class}</td>
<td>${stu.roll_no}</td>
<td>${stu.email}</td>
<td>${stu.phone}</td>
<td class="text-center">
    <button class="btn btn-info btn-sm viewStudentBtn" data-id="${stu.id}" title="View Details"><i class="fas fa-eye"></i></button>
    <button class="btn btn-primary btn-sm editStudentBtn" data-id="${stu.id}" title="Edit"><i class="fas fa-edit"></i></button>
    <button class="btn btn-danger btn-sm deleteStudentBtn" data-id="${stu.id}" title="Delete"><i class="fas fa-trash"></i></button>
</td>
</tr>`;
                    });
                    $('#studentTableBody').html(html);

                    // Destroy old DataTable and re-init
                    if ($.fn.DataTable.isDataTable('#studentTable')) {
                        studentTable.destroy();
                    }
                    studentTable = $('#studentTable').DataTable({ responsive: true, pageLength: 10 });
                }
            }
        });
    };
    loadStudentTable();

    // =========================
    // Reset Modal on open (for Add)
    // =========================
    $('#addStudentBtn').on('click', function () {
        $('#studentForm')[0].reset();
        $('#studentId').val('');
        $('#studentUsername').val('');
        $('#studentPassword').val('1234');
        $('#studentPhotoPreview').attr('src', 'default.png');
        $('#addStudentModal .modal-title').text('Add Student');

        // Clear any previous validation errors if you have them
        $('#addStudentModal').modal('show');
    });

    // =========================
    // Generate Roll No
    // =========================
    $('#studentClass').on('change', function () {
        const cls = $(this).val();
        if (!cls) { $('#studentRoll').val(''); return; }
        $.ajax({
            url: '../../qoryooley_School/controller/api/student_api.php',
            type: 'POST',
            data: { action: 'next_roll_no', class: cls },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') $('#studentRoll').val(res.next_roll);
            }
        });
    });

    // =========================
    // Save (Add/Edit)
    // =========================
    $('#saveStudentBtn').on('click', function () {
        const form = $('#studentForm')[0];
        const formData = new FormData(form);
        formData.set('action', $('#studentId').val() ? 'edit' : 'add');
        if ($('#studentId').val()) formData.set('id', $('#studentId').val());

        $.ajax({
            url: '../../qoryooley_School/controller/api/student_api.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    Swal.fire('Success', res.message, 'success');
                    $('#addStudentModal').modal('hide');

                    // Reset form after save
                    $('#studentForm')[0].reset();
                    $('#studentId').val('');

                    // Refresh table
                    loadStudentTable();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    });

    // =========================
    // Edit Student
    // =========================
    $(document).on('click', '.editStudentBtn', function () {
        const id = $(this).data('id');

        // Always reset first before loading student data
        $('#studentForm')[0].reset();

        $.ajax({
            url: '../../qoryooley_School/controller/api/student_api.php',
            type: 'POST',
            data: { action: 'fetch_single', id },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    const stu = res.data;
                    $('#studentId').val(stu.id);
                    $('#studentName').val(stu.full_name);
                    $('#studentClass').val(stu.class);
                    $('#studentRoll').val(stu.roll_no);
                    $('#studentEmail').val(stu.email);
                    $('#studentPhone').val(stu.phone);
                    $('#studentStatus').val(stu.status);
                    $('#studentAddress').val(stu.address);
                    $('#studentGuardian').val(stu.guardian_name);
                    $('#studentGuardianPhone').val(stu.guardian_phone);
                    $('#studentAdmissionDate').val(stu.admission_date);
                    $('#studentNationalID').val(stu.national_id);
                    $('#studentUsername').val(stu.username);
                    $('#studentPhotoPreview').attr(
                        'src',
                        stu.photo ? '/qoryooley_school/uploads/students/' + stu.photo : 'default.png'
                    );

                    $('#addStudentModal .modal-title').text('Edit Student');
                    $('#addStudentModal').modal('show');
                }
            }
        });
    });

    // =========================
    // Delete Student
    // =========================
    $(document).on('click', '.deleteStudentBtn', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Confirm Delete',
            text: 'This will remove the student!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '../../qoryooley_School/controller/api/student_api.php',
                    type: 'POST',
                    data: { action: 'delete', id },
                    dataType: 'json',
                    success: function (res) {
                        if (res.status === 'success') {
                            Swal.fire('Deleted', res.message, 'success');
                            loadStudentTable();
                        }
                    }
                });
            }
        });
    });

    // =========================
    // View Student
    // =========================
    $(document).on('click', '.viewStudentBtn', function () {
        const id = $(this).data('id');
        $.ajax({
            url: '../../qoryooley_School/controller/api/student_api.php',
            type: 'POST',
            data: { action: 'fetch_single', id },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    const stu = res.data;
                    $('#viewStudentPhoto').attr(
                        'src',
                        stu.photo ? '/qoryooley_school/uploads/students/' + stu.photo : 'https://via.placeholder.com/150'
                    );

                    const html = `
<tr><th>Full Name</th><td>${stu.full_name}</td></tr>
<tr><th>Class</th><td>${stu.class}</td></tr>
<tr><th>Roll No</th><td>${stu.roll_no}</td></tr>
<tr><th>Date of Birth</th><td>${stu.dob || '-'}</td></tr>
<tr><th>Gender</th><td>${stu.gender || '-'}</td></tr>
<tr><th>Email</th><td>${stu.email}</td></tr>
<tr><th>Phone</th><td>${stu.phone}</td></tr>
<tr><th>Address</th><td>${stu.address || '-'}</td></tr>
<tr><th>Guardian</th><td>${stu.guardian_name || '-'} (${stu.guardian_phone || '-'})</td></tr>
<tr><th>Admission Date</th><td>${stu.admission_date || '-'}</td></tr>
<tr><th>National ID</th><td>${stu.national_id || '-'}</td></tr>
<tr><th>Status</th><td>${stu.status}</td></tr>`;
                    $('#viewStudentBody').html(html);
                    $('#viewStudentModal').modal('show');
                }
            }
        });
    });

});
