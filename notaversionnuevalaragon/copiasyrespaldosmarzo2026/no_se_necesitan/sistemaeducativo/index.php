<?php
ob_start();
include_once('sesion.php');
?>


<!DOCTYPE html>
<html >
<head>
  <meta charset="UTF-8">
  <title>Login Form</title>
  
  
  
      <link rel="stylesheet" href="css/style.css">

  
</head>

<body>
  <link href='http://fonts.googleapis.com/css?family=Source+Sans+Pro' rel='stylesheet' type='text/css'>


<p>&nbsp;</p>
<table width="1373" border="1">
  <tbody>
    <tr>
      <td height="98" align="center" bgcolor="#F3F992"><table width="631" border="1">
        <caption>&nbsp;
          </caption>
        <tbody>
          <tr>
          
            <td width="621" height="38" align="center" bgcolor="#1A119B"><strong><font color="F7F7FB">BIENVENIDOS </font> </strong></td>
          </tr>
        </tbody>
      </table>
        <p>&nbsp;</p>
      <p><img src="imagenes/imagenheaderindex.png" width="769" height="156" alt=""/></p></td>
    </tr>
  </tbody>
</table>
<p>&nbsp;</p>
<img src="imagenes/fotologin.jpg" width="341" height="240" align="left">
 <form action="autentica.php" method="post">
  <h4> Acceso </h4>
  <input class="name"  name="usuario"   type="text" placeholder="Usuario" />
  <input class="pw"  name="contrasena"  type="password" placeholder="Password"/>
  <li><a href="#">Olvidaste tu contraseña?</a></li>
  <input class="button" type="submit" value="Entrar"/>
</form>
  
  
</body>
</html>
