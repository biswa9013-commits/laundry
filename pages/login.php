<?php

session_start();

include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $adminEmail = 'biswa9013@gmail.com';
    $adminPassword = '123456';

    if ($email === $adminEmail) {
        if ($password === $adminPassword) {
            $adminName = 'Admin';
            $adminPasswordHash = password_hash($adminPassword, PASSWORD_DEFAULT);
            $adminRole = 'admin';

            $lookupSql = "SELECT id FROM register WHERE email = ?";
            $lookupStmt = mysqli_prepare($conn, $lookupSql);
            mysqli_stmt_bind_param($lookupStmt, "s", $adminEmail);
            mysqli_stmt_execute($lookupStmt);
            $adminResult = mysqli_stmt_get_result($lookupStmt);
            $adminUser = mysqli_fetch_assoc($adminResult);
            mysqli_stmt_close($lookupStmt);

            if ($adminUser) {
                $saveSql = "UPDATE register SET user_name = ?, password = ?, role = ? WHERE id = ?";
                $saveStmt = mysqli_prepare($conn, $saveSql);
                mysqli_stmt_bind_param(
                    $saveStmt,
                    "sssi",
                    $adminName,
                    $adminPasswordHash,
                    $adminRole,
                    $adminUser['id']
                );
            } else {
                $saveSql = "INSERT INTO register (user_name, email, password, role) VALUES (?, ?, ?, ?)";
                $saveStmt = mysqli_prepare($conn, $saveSql);
                mysqli_stmt_bind_param(
                    $saveStmt,
                    "ssss",
                    $adminName,
                    $adminEmail,
                    $adminPasswordHash,
                    $adminRole
                );
            }

            mysqli_stmt_execute($saveStmt);
            mysqli_stmt_close($saveStmt);

            session_regenerate_id(true);
            $_SESSION['id'] = 'admin';
            $_SESSION['user_name'] = $adminName;
            $_SESSION['role'] = $adminRole;

            header("Location: show.php");
            exit();
        }

        echo "Incorrect Password!";
    } else {
        // Find user by email
        $sql = "SELECT * FROM register WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            // Verify password
            if (password_verify($password, $user['password'])) {

                // Create session
                session_regenerate_id(true);

                $_SESSION['id'] = $user['id'];
                $_SESSION['user_name'] = $user['user_name'];
                $_SESSION['role'] = $user['role'] === 'admin' ? 'admin' : 'user';

                if ($_SESSION['role'] === 'admin') {
                    header("Location: show.php");
                } else {
                    header("Location: ../index.php");
                }
                exit();

            } else {

                echo "Incorrect Password!";
            }

        } else {

            echo "Email Not Registered!";
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);

?>