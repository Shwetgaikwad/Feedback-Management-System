<?php
require('top.inc.php');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecom"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize message variable
$message = "";

// Add department
if (isset($_POST['add_department'])) {
    $department = $_POST['department'];

    // Check if the department already exists
    $check_sql = "SELECT * FROM facultydepartment WHERE name='$department'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $message = "Department already added.";
    } else {
        $sql = "INSERT INTO facultydepartment (name) VALUES ('$department')";
        if ($conn->query($sql) === TRUE) {
            $message = "Department added successfully.";
        } else {
            $message = "Error adding department: " . $conn->error;
        }
    }
}

// Add user
if (isset($_POST['add_user'])) {
    $department_id = $_POST['department'];
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password']; // Store password as plain text

    $sql = "INSERT INTO facultylogin (department_id, fullname, username, password) VALUES ('$department_id', '$fullname', '$username', '$password')";
    if ($conn->query($sql) === TRUE) {
        $message = "User added successfully.";
    } else {
        $message = "Error adding user: " . $conn->error;
    }
}

// Update user
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $department_id = $_POST['department'];
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password']; // Store password as plain text

    $sql = "UPDATE facultylogin SET department_id='$department_id', fullname='$fullname', username='$username', password='$password' WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $message = "User updated successfully.";
    } else {
        $message = "Error updating user: " . $conn->error;
    }
}

// Delete user
if (isset($_POST['delete_user'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM facultylogin WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $message = "User deleted successfully.";
    } else {
        $message = "Error deleting user: " . $conn->error;
    }
}

// Fetch users
$sql = "SELECT facultylogin.*, facultydepartment.name AS department_name FROM facultylogin JOIN facultydepartment ON facultylogin.department_id = facultydepartment.id";
$result = $conn->query($sql);

// Fetch departments
$departments_result = $conn->query("SELECT * FROM facultydepartment");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
    /* General Styles */
body {
    font-family: 'Times New Roman', Times, serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Container Styles */
.container {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Form Styles */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

form {
    margin-bottom: 20px;
}

form label,
form input,
form select,
form button {
    display: block;
    width: 100%;
    margin-bottom: 10px;
}

form input,
form select {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

form button {
   background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
    color: white;
    padding: 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

form button:hover {
    background-color: #45a049;
}

/* Icon Styles */
.login__eye {
    position: absolute;
    margin: 12.5% 54.5%;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}

form .relative {
    position: relative;
}

form input[type="password"] {
    padding-right: 30px;
}

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th,
table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

table th {
    background-color: #f2f2f2;
    color: #333;
}

.actions button {
    background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
}
.actions button:hover {
    background: #e04d4d;
}
.actions form {
    display: inline-block;
}
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Faculty</h2>
        <form method="POST">
            <label> Department Name:
            <input type="text" name="department" placeholder=" " required>
            <button type="submit" name="add_department">Add Department</button></label>
        </form>

        <?php if ($message != ""): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" id="user_id">
            <select name="department" id="department" required>
                <option value="" disabled selected>Select Department</option>
                <?php while ($row = $departments_result->fetch_assoc()) : ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                <?php endwhile; ?>
            </select>
			<input type="text" name="fullname" id="fullname" placeholder="Full Name" required>
            <input type="text" name="username" id="username" placeholder="Faculty ID" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <i class="ri-eye-off-line login__eye" id="password-eye"></i>
            <button type="submit" name="add_user" id="add_button">Add User</button>
            <button type="submit" name="update_user" id="update_button" style="display:none;">Update User</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Department</th>
                    <th>Full Name</th>
                    <th>Faculty ID</th>
                    <th>Password</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['department_name']; ?></td>
                        <td><?php echo $row['fullname']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['password']; ?></td>
                        <td class="actions">
                            <button onclick="editUser('<?php echo $row['id']; ?>', '<?php echo $row['department_id']; ?>', '<?php echo $row['fullname']; ?>', '<?php echo $row['username']; ?>')">Edit</button>
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="delete_user">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        function editUser(id, department_id, fullname, username) {
            document.getElementById('user_id').value = id;
            document.getElementById('department').value = department_id;
            document.getElementById('fullname').value = fullname;
            document.getElementById('username').value = username;
            document.getElementById('password').value = '';
            document.getElementById('add_button').style.display = 'none';
            document.getElementById('update_button').style.display = 'inline-block';
        }

        // Show/hide password functionality
        const showHiddenPass = (inputId, eyeId) => {
            const input = document.getElementById(inputId),
                  iconEye = document.getElementById(eyeId);

            iconEye.addEventListener('click', () => {
                // Change password to text
                if (input.type === 'password') {
                    // Switch to text
                    input.type = 'text';

                    // Icon change
                    iconEye.classList.add('ri-eye-line');
                    iconEye.classList.remove('ri-eye-off-line');
                } else {
                    // Change to password
                    input.type = 'password';

                    // Icon change
                    iconEye.classList.remove('ri-eye-line');
                    iconEye.classList.add('ri-eye-off-line');
                }
            });
        }

        showHiddenPass('password', 'password-eye');
    </script>
</body>
</html>

<?php
$conn->close();
?>