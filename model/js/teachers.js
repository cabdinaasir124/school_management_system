$(document).ready(function() {
    let teacherTable;

    const fetchTeachers = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/teacher_api.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    let rows = '';
                    res.data.forEach((teacher, index) => {
                        rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${teacher.fullname}</td>
                            <td>${teacher.email}</td>
                            <td>${teacher.phone}</td>
                            <td>${teacher.specialization}</td>
                            <td>${teacher.qualification}</td>
                            <td>${teacher.salary}</td>
                            <td>${teacher.status}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning editTeacherBtn" data-id="${teacher.id}">Edit</button>
                                <button class="btn btn-sm btn-danger deleteTeacherBtn" data-id="${teacher.id}">Delete</button>
                            </td>
                        </tr>`;
                    });
                    $('#teacherTableBody').html(rows);

                    // Initialize / Reinitialize DataTable
                    if ($.fn.DataTable.isDataTable('#teacherTable')) {
                        teacherTable.destroy();
                    }
                    teacherTable = $('#teacherTable').DataTable({
                        responsive: true,
                        dom: 'Bfrtip',
                        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
                    });
                }
            }
        });
    };

    fetchTeachers(); // Initial fetch

    // Save Teacher
    $('#saveTeacherBtn').click(function() {
        const formData = $('#teacherForm').serialize() + '&action=add';
        $.ajax({
            url: '../../qoryooley_School/controller/api/teacher_api.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    Swal.fire('Success', res.message, 'success');
                    $('#addTeacherModal').modal('hide');
                    $('#teacherForm')[0].reset();
                    fetchTeachers();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    });

    // Delete Teacher
    $(document).on('click', '.deleteTeacherBtn', function() {
        const teacherId = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This teacher will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed) {
                $.ajax({
                    url: '../../qoryooley_School/controller/api/teacher_api.php',
                    type: 'POST',
                    data: { action: 'delete', id: teacherId },
                    dataType: 'json',
                    success: function(res) {
                        if(res.status === 'success') {
                            Swal.fire('Deleted!', res.message, 'success');
                            fetchTeachers();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    }
                });
            }
        });
    });

    // Edit Teacher (fetch data and populate modal)
    $(document).on('click', '.editTeacherBtn', function() {
        const teacherId = $(this).data('id');
        $.ajax({
            url: '../../qoryooley_School/controller/api/teacher_api.php',
            type: 'POST',
            data: { action: 'fetch_single', id: teacherId },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    const t = res.data;
                    $('#teacherForm [name="fullname"]').val(t.fullname);
                    $('#teacherForm [name="email"]').val(t.email);
                    $('#teacherForm [name="phone"]').val(t.phone);
                    $('#teacherForm [name="gender"]').val(t.gender);
                    $('#teacherForm [name="date_of_birth"]').val(t.date_of_birth);
                    $('#teacherForm [name="specialization"]').val(t.specialization);
                    $('#teacherForm [name="qualification"]').val(t.qualification);
                    $('#teacherForm [name="salary"]').val(t.salary);
                    $('#teacherForm [name="address"]').val(t.address);
                    $('#teacherForm [name="status"]').val(t.status);
                    
                    $('#addTeacherModal').modal('show');
                    $('#saveTeacherBtn').attr('data-id', teacherId).text('Update');
                }
            }
        });
    });

    // Update Teacher
    $('#saveTeacherBtn').click(function() {
        const teacherId = $(this).attr('data-id');
        if(teacherId) {
            const formData = $('#teacherForm').serialize() + '&action=update&id=' + teacherId;
            $.ajax({
                url: '../../qoryooley_School/controller/api/teacher_api.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(res) {
                    if(res.status === 'success') {
                        Swal.fire('Updated!', res.message, 'success');
                        $('#addTeacherModal').modal('hide');
                        $('#teacherForm')[0].reset();
                        $('#saveTeacherBtn').removeAttr('data-id').text('Save');
                        fetchTeachers();
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                }
            });
        }
    });
});
