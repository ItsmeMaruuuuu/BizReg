<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "lgu3");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ============================
//  REGISTER (Sign Up)
// ============================
if (isset($_POST['register'])) {
    $username = $conn->real_escape_string($_POST['regUser']);
    $email = $conn->real_escape_string($_POST['regEmail']);
    $password = password_hash($_POST['regPass'], PASSWORD_DEFAULT); // secure hash
    $role = ucfirst(strtolower($conn->real_escape_string($_POST['regRole']))); // User or Admin

    // Check if email already exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.location='index.html';</script>";
        exit();
    }

    // Insert new user
    $sql = "INSERT INTO users (username, email, password, role) 
            VALUES ('$username', '$email', '$password', '$role')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful! You can now log in.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// ============================
//  LOGIN
// ============================
if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['loginEmail']);
    $password = $_POST['loginPass'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' LIMIT 1");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Save session
            $_SESSION['user_id'] = $user['user_id'];  // ✅ FIXED
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] == 'Admin') {
                header("Location: adminpage.php");
            } else {
                header("Location: userpage.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid password!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('No account found with that email!'); window.location='index.php';</script>";
    }
}

$conn->close();
?>