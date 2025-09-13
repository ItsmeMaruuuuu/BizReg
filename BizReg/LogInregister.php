<?php
session_start();

// DB connection
$conn = new mysqli("localhost", "root", "", "lgu3");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Registration ---
if (isset($_POST['register'])) {
    $username = $conn->real_escape_string($_POST['regUser']);
    $email = $conn->real_escape_string($_POST['regEmail']);
    $password = password_hash($_POST['regPass'], PASSWORD_DEFAULT);
    $role = $_POST['regRole'];

    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    if ($conn->query($sql)) {
        // ✅ Account created successfully
        // Redirect back to login form instead of auto-login
        header("Location: index.php?registered=1");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// --- Login ---
if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['loginEmail']);
    $password = $_POST['loginPass'];

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === "Admin") {
                header("Location: adminpage.php");
            } else {
                header("Location: userpage.php");
            }
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No account found with that email!";
    }
}

$conn->close();
?>
