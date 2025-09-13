<?php

$server_name = 'localhost';
$user_name = 'root';
$password = '';
$db_name = 'school';

$conect = new mysqli($server_name, $user_name, $password, $db_name);

if ($conect->connect_error) {
  die('connection failed!' . $conect->connect_error);
}


// Create table if not exists
$createTableSQL = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone_number VARCHAR(20),
    group_name VARCHAR(50),
    dob DATE,
    gender VARCHAR(10),
    address TEXT,
    profile_picture VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$conect->query($createTableSQL);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if (isset($_POST['update_student_action']) && $_POST['update_student_action'] === 'update_student') {

    $id = intval($_POST['id']);
    $name = htmlspecialchars(trim($_POST['name']));

    if (empty($name)) {
      echo "Name is required ❌";
    }

    $email = $_POST['email'];


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "Invalid email ❌";
    }

    $phone_number = filter_var($_POST['phone_number'], FILTER_SANITIZE_NUMBER_INT);
    $group = $_POST['group'];
    $dob = trim($_POST['dob']);

    $gender = trim($_POST['gender']);
    $allowedGenders = ['Male', 'Female', 'Other'];

    if (!in_array($gender, $allowedGenders)) {
      die("Genders not found!");
    } else {
      $gender = $gender;
    }
    $address = htmlspecialchars(trim($_POST['address']), ENT_QUOTES, 'UTF-8');

    $uploadDir = __DIR__ . "/uploads/";
    $fileTmp = $_FILES['photo']['tmp_name'];
    $fileName = $_FILES['photo']['name'];
    $fileSize = $_FILES['photo']['size'];
    $fileError = $_FILES['photo']['error'];

    // Error checking

    if ($fileError !== UPLOAD_ERR_OK) {
      die("Error during upload.");
    }



    //  Validate size (max 2MB)


    if ($fileSize > 2 * 1024 * 1024) {
      die("File too large (max 2MB).");
    }


    // Validate MIME type


    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    $mime = finfo_file($finfo, $fileTmp);

    finfo_close($finfo);

    $allowed = ['image/jpeg' => '.jpg', 'image/png' => '.png'];


    if (!array_key_exists($mime, $allowed)) {
      die("Invalid file type. Only JPG and PNG allowed.");
    }

    // Generate safe filename
    $updatedFileName = uniqid('img_', true) . $allowed[$mime];

    // Move file to uploads folder

    if (!move_uploaded_file($fileTmp, $uploadDir . $updatedFileName)) {
      die("Failed to save file.");
    }


    $sql = "UPDATE students SET name='$name', email='$email', phone_number='$phone_number', group_name='$group', dob='$dob', gender='$gender', address='$address', profile_picture='$updatedFileName' WHERE id=$id";

    if ($conect->query($sql) === TRUE) {
      echo "✅ Student updated successfully!";
    } else {
      echo "❌ Error: " . $sql . "<br>" . $conect->error;
    }




  } elseif (isset($_POST['add_student_action']) && $_POST['add_student_action'] === 'addstudent') {

    $name = htmlspecialchars(trim($_POST['name']));
    var_dump($name);

    if (empty($name)) {
      echo "Name is required ❌";
    }

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "Invalid email ❌";
    }

    $phone_number = filter_var($_POST['phone_number'], FILTER_SANITIZE_NUMBER_INT);
    $group = $_POST['group'];
    $dob = trim($_POST['dob']);
    $gender = trim($_POST['gender']);
    $allowedGenders = ['Male', 'Female', 'Other'];

    if (!in_array($gender, $allowedGenders)) {
      die("Genders not found!");
    } else {
      $gender = $gender;
    }
    $address = htmlspecialchars(trim($_POST['address']), ENT_QUOTES, 'UTF-8');

    // files
    $uploadDir = __DIR__ . "/uploads/";
    $fileTmp = $_FILES['photo']['tmp_name'];
    $fileName = $_FILES['photo']['name'];
    $fileSize = $_FILES['photo']['size'];
    $fileError = $_FILES['photo']['error'];

    // Error checking

    if ($fileError !== UPLOAD_ERR_OK) {
      die("Error during upload.");
    }



    //  Validate size (max 2MB)


    if ($fileSize > 2 * 1024 * 1024) {
      die("File too large (max 2MB).");
    }


    // Validate MIME type


    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    $mime = finfo_file($finfo, $fileTmp);

    finfo_close($finfo);

    $allowed = ['image/jpeg' => '.jpg', 'image/png' => '.png'];


    if (!array_key_exists($mime, $allowed)) {
      die("Invalid file type. Only JPG and PNG allowed.");
    }

    // Generate safe filename
    $newFileName = uniqid('img_', true) . $allowed[$mime];

    // Move file to uploads folder

    if (!move_uploaded_file($fileTmp, $uploadDir . $newFileName)) {
      die("Failed to save file.");
    }

    $sql = "INSERT INTO students (name, email, phone_number, group_name, dob, gender, address, profile_picture)
          VALUES ('$name', '$email','$phone_number','$group','$dob','$gender','$address','$newFileName')";


    if ($conect->query($sql) === TRUE) {
      echo "✅ New student added successfully!";
    } else {
      echo "❌ Error: " . $sql . "<br>" . $conect->error;
    }



  }
}




$get_students_sql = "SELECT * FROM students";

$all_students = $conect->query($get_students_sql);





if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
  $id = intval($_POST['id']);
  $delete_student_sql = "DELETE FROM students WHERE id = $id";
  $conect->query($delete_student_sql);
  header('location: index.php');
  exit;

}


$editStudent = null;

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $edit_student_sql = "SELECT * FROM students WHERE id = $id LIMIT 1";
  $result = $conect->query($edit_student_sql);
  $editStudent = $result->fetch_assoc();

}


$conect->close();



?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration System</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">

</head>

<body>

  <h1>Student Registration System</h1>

  <div class="container">
    <div class="container-card">
      <form id="studentForm" method="post" enctype="multipart/form-data">

        <div>
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" value="<?php echo $editStudent['name'] ?? ''; ?>">
        </div>
        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?php echo $editStudent['email'] ?? ''; ?>">
        </div>
        <div>
          <label for="phone">Phone</label>
          <input type="text" id="phone" name="phone_number" value="<?php echo $editStudent['phone_number'] ?? ''; ?>">
        </div>
        <div>
          <label for="group">Group</label>


          <select id="group" name="group">
            <option value="">Select Group</option>
            <option <?php echo (($editStudent['group_name'] ?? '') === 'Science') ? 'selected' : ''; ?> value="Science">
              Science
            </option>
            <option <?php echo (($editStudent['group_name'] ?? '') === 'Commerce') ? 'selected' : ''; ?> value="Commerce">
              Commerce
            </option>
            <option <?php echo (($editStudent['group_name'] ?? '') === 'Arts') ? 'selected' : ''; ?> value="Arts">
              Arts
            </option>
          </select>
        </div>
        <div>
          <label for="dob">Date of Birth</label>
          <input type="date" id="dob" name="dob" value="<?php echo $editStudent['dob'] ?? ''; ?>">
        </div>
        <div>
          <label for="gender">Gender</label>
          <select id="gender" name="gender">
            <option value="">Select Gender</option>
            <option <?php echo (($editStudent['gender'] ?? '') === 'Male') ? 'selected' : '' ?> value="Male">Male</option>
            <option <?php echo (($editStudent['gender'] ?? '') === 'Female') ? 'selected' : '' ?> value="Female">Female
            </option>
            <option <?php echo (($editStudent['gender'] ?? '') === 'Other') ? 'selected' : '' ?> value="Other">Other
            </option>
          </select>



        </div>
        <div>
          <label for="address">Address</label>
          <textarea id="address" rows="3" name="address"><?php echo $editStudent['address'] ?? ''; ?></textarea>
        </div>
        <div>
          <label for="photo"><?php echo $editStudent ? 'Change Picture' : 'Upload Picture'; ?></label>
          <input type="file" id="photo" name="photo" accept="image/*"
            value="<?php echo $editStudent['profile_picture'] ?? ''; ?>">
        </div>
        <input type="hidden" name="id" value="<?php echo $editStudent['id'] ?? ''; ?>">


        <?php if ($editStudent): ?>
          <input type="hidden" name="update_student_action" value="update_student">
        <?php else: ?>
          <input type="hidden" name="add_student_action" value="addstudent">
        <?php endif; ?>
        <button type="submit"><?php echo $editStudent ? 'Update Student' : 'Add Student'; ?></button>
      </form>

    </div>

    <div class="mt-5 table-container container-card">
      <div class="table-responsive">
        <table class="table" id="studentTable">
          <thead class="table-light">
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

            <?php if ($all_students->num_rows > 0): ?>
              <?php while ($row = $all_students->fetch_assoc()): ?>

                <tr>
                  <td><img src="uploads/<?php echo $row['profile_picture']; ?>" alt="Photo"></td>
                  <td><?php echo $row['name']; ?></td>
                  <td><?php echo $row['email']; ?></td>
                  <td><?php echo $row['phone_number']; ?></td>
                  <td><?php echo $row['group_name']; ?></td>
                  <td><?php echo $row['dob']; ?></td>
                  <td><?php echo $row['gender']; ?></td>
                  <td><?php echo $row['address']; ?></td>
                  <td class="actions">
                    <form action="" method="post">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                      <button type="submit" class="delete">Delete</button>
                    </form>

                    <form action="" method="GET">
                      <input type="hidden" name="action" value="edit">
                      <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                      <button type="submit" class="edit">Edit</button>
                    </form>
                  </td>
                </tr>

              <?php endwhile; ?>

            <?php else: ?>

              <tr>
                <td>
                  <p><?php echo 'no data found'; ?></p>
                </td>
              </tr>
            <?php endif ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>




</body>

</html>