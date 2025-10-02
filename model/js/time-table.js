$(document).ready(function() {

    let ttTable;

    // ================================
    // Fetch Classes for filter and form
    // ================================
    const fetchClasses = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/class_Api.php',
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                let options = '<option disabled selected>-- Select Class --</option>';
                let filterOptions = '<option value="">All Classes</option>';
                res.forEach(cls => {
                    options += `<option value="${cls.id}">${cls.name} (${cls.level})</option>`;
                    filterOptions += `<option value="${cls.name}">${cls.name} (${cls.level})</option>`;
                });
                $('#ttClass').html(options);
                $('#filterClass').html(filterOptions);
            }
        });
    };

    fetchClasses();

    // ================================
    // Fetch Subjects and Teachers
    // ================================
    const fetchSubjects = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/subjects_Api.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    let options = '<option disabled selected>-- Select Subject --</option>';
                    res.data.forEach(sub => {
                        options += `<option value="${sub.id}">${sub.name}</option>`;
                    });
                    $('#ttSubject').html(options);
                }
            }
        });
    };

    const fetchTeachers = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/teacher_api.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    let options = '<option disabled selected>-- Select Teacher --</option>';
                    res.data.forEach(teacher => {
                        let prefix = (teacher.gender === 'Male') ? 'Mr. ' : 'Ms. ';
                        options += `<option value="${teacher.id}">${prefix}${teacher.fullname}</option>`;
                    });
                    $('#ttTeacher').html(options);
                }
            }
        });
    };

    fetchSubjects();
    fetchTeachers();

    // ================================
    // Load Time Table with DataTable + Print
    // ================================
    const loadTimeTable = () => {
        $.ajax({
            url: '../../qoryooley_School/controller/api/timeTable_Api.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    let html = '';
                    res.data.forEach((tt, index) => {
                        html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${tt.day}</td>
                            <td>${tt.class_name}</td>
                            <td>${tt.subject_name}</td>
                            <td>${tt.teacher_name}</td>
                            <td>${tt.start_time}</td>
                            <td>${tt.end_time}</td>
                            <td>${tt.status}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info editTTBtn" data-id="${tt.id}">Edit</button>
                                <button class="btn btn-sm btn-danger deleteTTBtn" data-id="${tt.id}">Delete</button>
                            </td>
                        </tr>`;
                    });
                    $('#timeTableBody').html(html);

                    // Destroy previous instance
                    if ($.fn.DataTable.isDataTable('#timeTableTable')) {
                        $('#timeTableTable').DataTable().destroy();
                    }

                    // Initialize DataTable with Print Button
                    ttTable = $('#timeTableTable').DataTable({
    responsive: true,
    ordering: true,
    searching: true,
    pageLength: 10,
    dom: 'Bfrtip',
    buttons: [
        {
            extend: 'print',
            text: '<i class="bi bi-printer"></i> Print',
            className: 'btn btn-success btn-sm',
            title: '',
            customize: function (win) {
                const $body = $(win.document.body);

                // Add school logo and header
                $body.prepend(`
                    <div style="text-align:center; margin-bottom:20px;">
                        <img src="path_to_logo/logo.png" style="height:80px; margin-bottom:10px;">
                        <h3 style="margin:0; font-weight:bold;">QORYOOLEY PRIMARY AND SECONDARY SCHOOL</h3>
                        <h4 style="margin:0; font-weight:normal;">Official Time Table</h4>
                        <hr style="border-top:2px solid #000;">
                    </div>
                `);

                // Table styling
                $body.find('table')
                    .addClass('table table-bordered table-striped')
                    .css({
                        'width': '100%',
                        'font-size': '12pt',
                        'text-align': 'center'
                    })
                    .find('td:last-child, th:last-child') // remove last column (actions)
                    .remove();

                // Optional footer
                $(win.document.body).append(`
                    <div style="text-align:right; margin-top:20px; font-size:10pt;">
                        Printed on: ${new Date().toLocaleDateString()}
                    </div>
                `);
            }
        }
    ]
});



                    // Apply class filter
                    $('#filterClass').on('change', function() {
                        let selectedClass = $(this).val();
                        if(selectedClass) {
                            ttTable.column(2).search('^'+selectedClass+'$', true, false).draw();
                        } else {
                            ttTable.column(2).search('').draw();
                        }
                    });

                }
            }
        });
    };

    loadTimeTable();

    // ================================
    // Save/Add Time Table
    // ================================
    $('#saveTimeTableBtn').click(function() {
        const data = {
            id: $('#ttId').val(),
            day: $('#ttDay').val(),
            class_id: $('#ttClass').val(),
            subject_id: $('#ttSubject').val(),
            teacher_id: $('#ttTeacher').val(),
            start_time: $('#ttStartTime').val(),
            end_time: $('#ttEndTime').val(),
            status: $('#ttStatus').val(),
            action: $('#ttId').val() ? 'edit' : 'add'
        };

        $.ajax({
            url: '../../qoryooley_School/controller/api/timeTable_Api.php',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success'){
                    Swal.fire('Success', res.message, 'success');
                    $('#addTimeTableModal').modal('hide');
                    $('#timeTableForm')[0].reset();
                    loadTimeTable();
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    });

    // ================================
    // Edit & Delete Actions
    // ================================
    $(document).on('click', '.editTTBtn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: '../../qoryooley_School/controller/api/timeTable_Api.php',
            type: 'POST',
            data: { action: 'fetch_single', id: id },
            dataType: 'json',
            success: function(res) {
                if(res.status === 'success') {
                    const tt = res.data;
                    $('#ttId').val(tt.id);
                    $('#ttDay').val(tt.day);
                    $('#ttClass').val(tt.class_id);
                    $('#ttSubject').val(tt.subject_id);
                    $('#ttTeacher').val(tt.teacher_id);
                    $('#ttStartTime').val(tt.start_time);
                    $('#ttEndTime').val(tt.end_time);
                    $('#ttStatus').val(tt.status);
                    $('#addTimeTableModal').modal('show');
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    });

    $(document).on('click', '.deleteTTBtn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the time table entry!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: '../../qoryooley_School/controller/api/timeTable_Api.php',
                    type: 'POST',
                    data: { action: 'delete', id: id },
                    dataType: 'json',
                    success: function(res) {
                        if(res.status === 'success'){
                            Swal.fire('Deleted!', res.message, 'success');
                            loadTimeTable();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    }
                });
            }
        });
    });

});
