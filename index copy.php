<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', sans-serif; }
    body { background: #f3f4f6; padding: 20px; }

    h1 { text-align:center; margin-bottom:20px; color:#111827; }

    .container { max-width: 900px; margin:0 auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
    
    form { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:30px; }
    form label { display:block; margin-bottom:5px; font-weight:600; color:#374151; }
    form input, form select, form textarea { width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px; outline:none; transition:0.2s; }
    form input:focus, form select:focus, form textarea:focus { border-color:#3b82f6; box-shadow:0 0 5px rgba(59,130,246,0.3); }
    form button { grid-column: span 2; padding:12px; border:none; background:#3b82f6; color:#fff; font-size:1rem; font-weight:600; border-radius:6px; cursor:pointer; transition:0.3s; }
    form button:hover { background:#2563eb; }

    .table-container { overflow-x:auto; }
    table { width:100%; border-collapse: collapse; }
    table th, table td { padding:12px; border-bottom:1px solid #e5e7eb; text-align:left; }
    table th { background:#f9fafb; color:#374151; font-weight:600; }
    table td img { width:50px; height:50px; border-radius:50%; object-fit:cover; }

    .actions button { margin-right:5px; padding:5px 10px; border:none; border-radius:5px; cursor:pointer; }
    .actions .edit { background:#10b981; color:#fff; }
    .actions .delete { background:#ef4444; color:#fff; }
    .actions button:hover { opacity:0.9; }
  </style>
</head>
<body>

  <h1>Student Registration System</h1>

  <div class="container">
    <form id="studentForm">
      <div>
        <label for="name">Full Name</label>
        <input type="text" id="name" required>
      </div>
      <div>
        <label for="email">Email</label>
        <input type="email" id="email" required>
      </div>
      <div>
        <label for="phone">Phone</label>
        <input type="tel" id="phone" required>
      </div>
      <div>
        <label for="group">Group</label>
        <select id="group" required>
          <option value="">Select Group</option>
          <option value="Science">Science</option>
          <option value="Commerce">Commerce</option>
          <option value="Arts">Arts</option>
        </select>
      </div>
      <div>
        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" required>
      </div>
      <div>
        <label for="gender">Gender</label>
        <select id="gender" required>
          <option value="">Select Gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </div>
      <div>
        <label for="address">Address</label>
        <textarea id="address" rows="3" required></textarea>
      </div>
      <div>
        <label for="photo">Profile Picture</label>
        <input type="file" id="photo" accept="image/*">
      </div>
      <button type="submit">Add Student</button>
    </form>

    <div class="table-container">
      <table id="studentTable">
        <thead>
          <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Group</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Dynamic rows here -->
        </tbody>
      </table>
    </div>
  </div>

<script>
  const form = document.getElementById('studentForm');
  const tableBody = document.querySelector('#studentTable tbody');

  let students = JSON.parse(sessionStorage.getItem('students') || '[]');
  let editIndex = -1;

  function renderTable() {
    tableBody.innerHTML = '';
    students.forEach((student, index) => {
      const row = document.createElement('tr');

      row.innerHTML = `
        <td><img src="${student.photo || 'https://via.placeholder.com/50'}" alt="Photo"></td>
        <td>${student.name}</td>
        <td>${student.email}</td>
        <td>${student.phone}</td>
        <td>${student.group}</td>
        <td>${student.dob}</td>
        <td>${student.gender}</td>
        <td>${student.address}</td>
        <td class="actions">
          <button class="edit" onclick="editStudent(${index})">Edit</button>
          <button class="delete" onclick="deleteStudent(${index})">Delete</button>
        </td>
      `;
      tableBody.appendChild(row);
    });
  }

  function deleteStudent(index) {
    if(confirm('Are you sure you want to delete this student?')) {
      students.splice(index, 1);
      sessionStorage.setItem('students', JSON.stringify(students));
      renderTable();
    }
  }

  function editStudent(index) {
    const student = students[index];
    document.getElementById('name').value = student.name;
    document.getElementById('email').value = student.email;
    document.getElementById('phone').value = student.phone;
    document.getElementById('group').value = student.group;
    document.getElementById('dob').value = student.dob;
    document.getElementById('gender').value = student.gender;
    document.getElementById('address').value = student.address;
    editIndex = index;
  }

  function readPhoto(file) {
    return new Promise((resolve) => {
      if(!file) return resolve('');
      const reader = new FileReader();
      reader.onload = () => resolve(reader.result);
      reader.readAsDataURL(file);
    });
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const photoFile = document.getElementById('photo').files[0];
    const photoData = await readPhoto(photoFile);

    const studentData = {
      name: document.getElementById('name').value,
      email: document.getElementById('email').value,
      phone: document.getElementById('phone').value,
      group: document.getElementById('group').value,
      dob: document.getElementById('dob').value,
      gender: document.getElementById('gender').value,
      address: document.getElementById('address').value,
      photo: photoData
    };

    if(editIndex >= 0) {
      students[editIndex] = studentData;
      editIndex = -1;
    } else {
      students.push(studentData);
    }

    sessionStorage.setItem('students', JSON.stringify(students));
    form.reset();
    renderTable();
  });

  // Initial render
  renderTable();
</script>

</body>
</html>
