 <?php
  include '../includes/header.php'; 
    // session_start();

 if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
     header("Location: ../index.php");
     exit();
 }

 include '../includes/db.php';

 $sql = "SELECT id, user_name, email, COALESCE(NULLIF(role, ''), 'user') AS role FROM register";
 $result = mysqli_query($conn, $sql);
 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
     <meta charset="UTF-8">
     <title>Registered People</title>
     <style>
         body {
             font-family: Arial, sans-serif;
             padding: 30px;
             align-items: center;
             text-align: center;
         }
         table {
             width: 60%;
             border-collapse: collapse;
             margin: 0 auto;
             padding-top: 40px;
             text-align: center;
             
         }
         th, td {
             border: 1px solid #ddd;
             padding: 10px;
             text-align: left;
         }
         th {
             background-color: #128b8d;
             color: white;
         }
     </style>
 </head>
 <body>
     <h1>Registered People</h1>

     <table>
         <thead>
             <tr>
                 <th>ID</th>
                 <th>User Name</th>
                 <th>Email</th>
                 <th>Role</th>
             </tr>
         </thead>
         <tbody>
             <?php if ($result && mysqli_num_rows($result) > 0): ?>
                 <?php while ($user = mysqli_fetch_assoc($result)): ?>
                     <tr>
                         <td><?= htmlspecialchars($user['id']) ?></td>
                         <td><?= htmlspecialchars($user['user_name']) ?></td>
                         <td><?= htmlspecialchars($user['email']) ?></td>
                         <td><?= htmlspecialchars($user['role']) ?></td>
                     </tr>
                 <?php endwhile; ?>
             <?php else: ?>
                 <tr>
                     <td colspan="4">No registered users found.</td>
                 </tr>
             <?php endif; ?>
         </tbody>
     </table>
 </body>
 </html>

 <?php mysqli_close($conn); ?>