<?php

session_start();
session_unset();

// go to the login page

header('location: ../login.php');

?>