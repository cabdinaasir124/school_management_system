const API_URL = "../../qoryooley_School/controller/api/class_Api.php";

const classTableBody = document.getElementById("classTableBody");
const saveClassBtn = document.getElementById("saveClassBtn");
let editMode = false;
let editId = null;
let dataTable;

// ==========================
// Fetch Classes from API
// ==========================
async function fetchClasses() {
  try {
    const res = await fetch(API_URL);
    const data = await res.json();
    renderTable(data);
  } catch (error) {
    console.error("Error fetching classes:", error);
  }
}

// ==========================
// Render Table and Initialize DataTable
// ==========================
function renderTable(classList) {
  if (dataTable) dataTable.destroy(); // Destroy previous instance

  classTableBody.innerHTML = "";
  classList.forEach((cls, index) => {
    classTableBody.innerHTML += `
      <tr>
        <td>${index + 1}</td>
        <td>${cls.name}</td>
        <td>${cls.level}</td>
        <td>${cls.section}</td>
        <td>${cls.capacity}</td>
        <td>${cls.teacher}</td>
        <td><span class="badge bg-${cls.status === "Active" ? "success" : "secondary"}">${cls.status}</span></td>
        <td class="text-center">
          <button class="btn btn-sm btn-warning me-1" onclick="editClass(${cls.id}, '${cls.name}', '${cls.level}', '${cls.section}', '${cls.capacity}', '${cls.teacher}', '${cls.status}')">Edit</button>
          <button class="btn btn-sm btn-danger" onclick="deleteClass(${cls.id})">Delete</button>
        </td>
      </tr>`;
  });

dataTable = $("#classTable").DataTable({
    responsive: true,
    destroy: true,
    dom: "Bfrtip",
    buttons: [
      { extend: "copy", className: "btn btn-sm btn-secondary" },
      { extend: "csv", className: "btn btn-sm btn-info" },
      { extend: "excel", className: "btn btn-sm btn-success" },
      { extend: "pdf", className: "btn btn-sm btn-danger" },
      {
        extend: "print",
        className: "btn btn-sm btn-dark",
        title: '',
        customize: function(win) {
          // Custom Header for printing
          $(win.document.body)
            .css('font-size', '10pt')
            .prepend(`
              <div style="text-align:center; margin-bottom:20px;">
                <h2 style="background-color:#007bff; color:white; padding:15px; border-radius:8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                  Qoryooley Primary & Secondary School
                </h2>
                <p style="font-size:14pt; margin:10px 0;">
                  Official Class Table
                </p>
                <hr style="border:2px solid #007bff; margin-bottom:20px;">
              </div>
            `);

          $(win.document.body).find('table')
            .addClass('compact')
            .css({
              'font-size':'inherit',
              'width':'100%',
              'border-collapse':'collapse',
              'border': '1px solid #ddd'
            });

          $(win.document.body).find('table thead')
            .css({
              'background-color':'#007bff',
              'color':'white',
              'font-size':'12pt',
              'text-align':'center'
            });

          $(win.document.body).find('table td, table th')
            .css({ 'padding': '10px', 'text-align':'center' });
        },
        exportOptions: {
          columns: ':not(:last-child)' // Exclude last column (Edit/Delete) for printing
        }
      }
    ]
});

}

// ==========================
// Save or Update Class
// ==========================
saveClassBtn.addEventListener("click", async () => {
  const classData = {
    id: editId,
    name: document.getElementById("className").value,
    level: document.getElementById("classLevel").value,
    section: document.getElementById("classSection").value,
    capacity: document.getElementById("classCapacity").value,
    teacher: document.getElementById("classTeacher").value,
    status: document.getElementById("classStatus").value,
  };

  try {
    const res = await fetch(API_URL, {
      method: editMode ? "PUT" : "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(classData)
    });
    const result = await res.json();

    if (result.success) {
      await Swal.fire({
        icon: "success",
        title: editMode ? "Updated!" : "Saved!",
        text: result.message || "Class saved successfully",
        timer: 1500,
        showConfirmButton: false
      });

      fetchClasses();
      document.getElementById("classForm").reset();
      const modal = bootstrap.Modal.getInstance(document.getElementById("addClassModal"));
      modal.hide();
      editMode = false;
      editId = null;
      saveClassBtn.innerText = "Save";
    } else {
      Swal.fire("Error", result.message, "error");
    }
  } catch (error) {
    console.error("Error saving class:", error);
  }
});

// ==========================
// Delete Class
// ==========================
async function deleteClass(id) {
  const confirmDelete = await Swal.fire({
    title: "Are you sure?",
    text: "This action cannot be undone!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Yes, delete it!"
  });

  if (confirmDelete.isConfirmed) {
    try {
      const res = await fetch(API_URL, {
        method: "DELETE",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id })
      });
      const result = await res.json();
      if (result.success) {
        Swal.fire("Deleted!", "Class has been deleted.", "success");
        fetchClasses();
      } else {
        Swal.fire("Error", result.message, "error");
      }
    } catch (error) {
      console.error("Error deleting class:", error);
    }
  }
}

// ==========================
// Edit Class
// ==========================
function editClass(id, name, level, section, capacity, teacher, status) {
  document.getElementById("className").value = name;
  document.getElementById("classLevel").value = level;
  document.getElementById("classSection").value = section;
  document.getElementById("classCapacity").value = capacity;
  document.getElementById("classTeacher").value = teacher;
  document.getElementById("classStatus").value = status;

  editMode = true;
  editId = id;
  saveClassBtn.innerText = "Update";

  const modal = new bootstrap.Modal(document.getElementById("addClassModal"));
  modal.show();
}

// ==========================
// Initialize
// ==========================
fetchClasses();
