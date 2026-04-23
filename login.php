<?php include "db.php"; ?>

<h2>Login</h2>

<form method="POST">
  <input name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>

<?php
if($_POST){
  $e = $_POST['email'];
  $p = $_POST['password'];

  $res = $conn->query("SELECT * FROM users WHERE email='$e'");
  $row = $res->fetch_assoc();

  if($row && password_verify($p, $row['password'])){
    echo "Login Success!";
  } else {
    echo "Invalid Login";
  }
}
?>