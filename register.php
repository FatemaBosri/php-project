<?php include "db.php"; ?>

<h2>Register</h2>

<form method="POST">
  <input name="username" placeholder="Username" required><br>
  <input name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Register</button>
</form>

<?php
if($_POST){
  $u = $_POST['username'];
  $e = $_POST['email'];
  $p = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $conn->query("INSERT INTO users(username,email,password) VALUES('$u','$e','$p')");
  echo "Registered Successfully!";
}
?>