
<?php
require_once "db.php";

$username = "admin";
$password = "Admin@123";

$check = $conn->prepare("SELECT id FROM admins WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "Admin account already exists.";
} else {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO admins (username, password) VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        echo "Admin account created successfully!";
        echo "<br>Username: admin";
        echo "<br>Password: Admin@123";
    } else {
        echo "Error creating admin account.";
    }

    $stmt->close();
}

$check->close();
$conn->close();
?>
