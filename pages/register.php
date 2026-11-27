<?php


include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['user_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user';

    $check_sql = "SELECT id FROM register WHERE email = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);

    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);

    $check_result = mysqli_stmt_get_result($check_stmt);

    if (mysqli_num_rows($check_result) > 0) {

        echo "Email already registered!";

    } else {

      
        $sql = "INSERT INTO register (user_name, email, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $name,
            $email,
            $hashed_password,
            $role
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: ../index.php?message=registration%20Successful");
            exit();

        } else {

            echo "Registration Failed!";
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($check_stmt);
}

mysqli_close($conn);

?>