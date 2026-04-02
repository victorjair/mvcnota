<?php
	session_start();
	session_destroy();
	//setcookie("cook_login"," ",time()-3600);
	//setcookie("cook_user_id"," ",time()-3600);
	//setcookie("cook_linea"," ",time()-3600);
	header("Location: ../indexACPS.php");
?>
