$(document).ready(function() {

    // ===============================
    // Fetch Classes
    // ===============================
    const fetchClasses = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/class_Api.php',
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                let options = '<option selected disabled>-- Select Class --</option>';
                res.forEach(cls => {
                    options += `<option value="${cls.id}" data-level="${cls.level}">${cls.name} (${cls.level})</option>`;
                });
                $('#subjectClass').html(options);
            }
        });
    };

    // ===============================
    // Fetch Teachers
    // ===============================
    const fetchTeachers = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/teacher_api.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    let options = '<option selected disabled>-- Select Teacher --</option>';
                    res.data.forEach(teacher => {
                        let prefix = teacher.gender === 'Male' ? 'Mr. ' : 'Ms. ';
                        options += `<option value="${teacher.id}">${prefix}${teacher.fullname}</option>`;
                    });
                    $('#subjectTeacher').html(options);
                }
            }
        });
    };

    fetchClasses();
    fetchTeachers();

    // ===============================
    // Auto-generate Subject Code
    // ===============================
    $('#subjectName').on('input', function() {
        let name = $(this).val().trim().toUpperCase().replace(/[^A-Z]/g, '');
        if(name.length > 4) name = name.slice(0, 4);
        const number = Math.floor(100 + Math.random() * 900); // 100-999
        $('#subjectCode').val(name + number);
    });

    // ===============================
    // DataTable reference
    // ===============================
    let subjectTable;

    // ===============================
    // Fetch Subjects and populate table
    // ===============================
    const fetchSubjects = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/subjects_Api.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    let rows = '';
                    res.data.forEach((subject, index) => {
                        rows += `<tr>
                            <td>${index + 1}</td>
                            <td>${subject.name}</td>
                            <td>${subject.code}</td>
                            <td>${subject.class_name || ''}</td>
                            <td>${subject.teacher_name || ''}</td>
                            <td>${subject.status}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning editSubjectBtn" data-id="${subject.id}">Edit</button>
                                <button class="btn btn-sm btn-danger deleteSubjectBtn" data-id="${subject.id}">Delete</button>
                            </td>
                        </tr>`;
                    });
                    $('#subjectTableBody').html(rows);

                    // Destroy existing DataTable if it exists
if($.fn.DataTable.isDataTable('#subjectTable')) {
    $('#subjectTable').DataTable().destroy();
}

// Initialize DataTable
subjectTable = $('#subjectTable').DataTable({
    responsive: true,
    ordering: true,
    searching: true,
    pageLength: 10,
    dom: 'Bfrtip',
    buttons: [
        'copy',
        'csv',
        'excel',
        'pdf',
        {
           extend: 'print',
title: '',
customize: function(win){
    // Add custom header
    $(win.document.body)
        .css('font-size', '10pt')
        .prepend(`
            <div style="text-align:center; margin-bottom:20px;">
                <h2 style="background-color:#007bff; color:white; padding:10px; border-radius:5px;">
                    Qoryooley Primary & Secondary School
                </h2>
                <p style="font-size:12pt; margin:5px 0;">Subjects Table</p>
                <hr style="border:1px solid #007bff; margin-bottom:20px;">
            </div>
        `);

    // Style table
    $(win.document.body).find('table')
        .addClass('compact')
        .css({
            'font-size':'inherit',
            'width':'100%',
            'border-collapse':'collapse'
        });

    // Style table header
    $(win.document.body).find('table thead')
        .css({
            'background-color':'#007bff',
            'color':'white'
        });

    // Optional: add some padding to table cells
    $(win.document.body).find('table td, table th')
        .css('padding', '8px');
},
exportOptions: {
    columns: ':not(:last-child)' // Exclude Edit/Delete
}

        }
    ]
});

                }
            }
        });
    };

    fetchSubjects(); // Initial fetch

    // ===============================
    // Save Subject (Add)
    // ===============================
    $('#saveSubjectBtn').click(saveNewSubject);

    function saveNewSubject() {
        const data = {
            name: $('#subjectName').val(),
            code: $('#subjectCode').val(),
            class_id: $('#subjectClass').val(),
            teacher_id: $('#subjectTeacher').val(),
            status: $('#subjectStatus').val(),
            action: 'add'
        };
        $.ajax({
            url: '../../qoryooley_School/controller/api/subjects_Api.php',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(res){
                if(res.status === 'success'){
                    Swal.fire('Success', res.message, 'success');
                    $('#addSubjectModal').modal('hide');
                    $('#subjectForm')[0].reset();
                    $('#subjectCode').val('');
                    fetchSubjects();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    }

    // ===============================
    // Edit Subject
    // ===============================
    $(document).on('click', '.editSubjectBtn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: '../../qoryooley_School/controller/api/subjects_Api.php',
            type: 'POST',
            data: { action: 'fetch_single', id: id },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    const s = res.data;
                    $('#subjectName').val(s.name);
                    $('#subjectCode').val(s.code);
                    $('#subjectClass').val(s.class_id);
                    $('#subjectTeacher').val(s.teacher_id);
                    $('#subjectStatus').val(s.status);
                    $('#addSubjectModal').modal('show');

                    // Rebind save button for edit
                    $('#saveSubjectBtn').off('click').click(function() {
                        $.ajax({
                            url: '../../qoryooley_School/controller/api/subjects_Api.php',
                            type: 'POST',
                            data: {
                                id: id,
                                name: $('#subjectName').val(),
                                code: $('#subjectCode').val(),
                                class_id: $('#subjectClass').val(),
                                teacher_id: $('#subjectTeacher').val(),
                                status: $('#subjectStatus').val(),
                                action: 'edit'
                            },
                            dataType: 'json',
                            success: function(res) {
                                if(res.status === 'success') {
                                    Swal.fire('Success', res.message, 'success');
                                    $('#addSubjectModal').modal('hide');
                                    $('#subjectForm')[0].reset();
                                    $('#subjectCode').val('');
                                    fetchSubjects();
                                    $('#saveSubjectBtn').off('click').click(saveNewSubject); // restore add
                                } else {
                                    Swal.fire('Error', res.message, 'error');
                                }
                            }
                        });
                    });
                }
            }
        });
    });

    // ===============================
    // Delete Subject
    // ===============================
    $(document).on('click', '.deleteSubjectBtn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the subject permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: '../../qoryooley_School/controller/api/subjects_Api.php',
                    type: 'POST',
                    data: { action: 'delete', id: id },
                    dataType: 'json',
                    success: function(res){
                        if(res.status === 'success'){
                            Swal.fire('Deleted!', res.message, 'success');
                            fetchSubjects();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    }
                });
            }
        });
    });

});
