<?php
if ($_POST['username'] == "admin" && $_POST['password'] == "1234") {
  echo "Login successful";
} else {
  echo "Wrong credentials";
}
?>
