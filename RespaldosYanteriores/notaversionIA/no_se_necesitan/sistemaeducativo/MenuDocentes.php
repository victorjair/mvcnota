<?php
include_once('sesionusuario.php');
include_once('header.php');
//session_start();
//session_destroy();
?>
<?php
/**
  *
 *
 */
include_once ("clase.php");// incluyo las clases a ser usadas
$action='index';
if(isset($_POST['action']))
{$action=$_POST['action'];}


$view= new stdClass(); // creo una clase standard para contener la vista
$view->disableLayout=false;// marca si usa o no el layout , si no lo usa imprime directamente el template




// para no utilizar un framework y simplificar las cosas uso este switch, la idea
// es que puedan apreciar facilmente cuales son las operaciones que se realizan
switch ($action)
{
    case 'index':
        $view->clientes=Cliente::getClientes(); // tree todos los clientes
        $view->contentTemplate="templates/clientesGrid.php"; // seteo el template que se va a mostrar
        break;
    case 'refreshGrid':
        $view->disableLayout=true; // no usa el layout
        $view->clientes=Cliente::getClientes();
        $view->contentTemplate="templates/clientesGrid.php"; // seteo el template que se va a mostrar
        break;
    case 'saveClient':
        // limpio todos los valores antes de guardarlos
        // por ls dudas venga algo raro
        $id=intval($_POST['id']);
        $nombre=cleanString($_POST['nombre']);
        $apellido=cleanString($_POST['apellido']);
        $fecha=cleanString($_POST['fecha']);
        $peso=cleanString($_POST['peso']);
        $cliente=new Cliente($id);
        $cliente->setNombre($nombre);
        $cliente->setApellido($apellido);
        $cliente->setFecha($fecha);
        $cliente->setPeso($peso);
        $cliente->save();
        break;
    case 'newClient':
        $view->client=new Cliente();
        $view->label='Nuevo Cliente';
        $view->disableLayout=true;
        $view->contentTemplate="templates/clientForm.php"; // seteo el template que se va a mostrar
        break;
    case 'editClient':
        $editId=intval($_POST['id']);
        $view->label='Editar Cliente';
        $view->client=new Cliente($editId);
        $view->disableLayout=true;
        $view->contentTemplate="templates/clientForm.php"; // seteo el template que se va a mostrar
        break;
    case 'deleteClient':
        $id=intval($_POST['id']);
        $client=new Cliente($id);
        $client->delete();
        die; // no quiero mostrar nada cuando borra , solo devuelve el control.
        break;
    default :
}

// si esta deshabilitado el layout solo imprime el template
if ($view->disableLayout==true)
{include_once ($view->contentTemplate);}
else
{include_once ('templates/layout.php');} // el layout incluye el template adentro
?>
<html>
<link href="css/styleplantilla.css" rel="stylesheet" type="text/css">

<p>&nbsp;</p>
	<form  method="post" class="form" action="agregar.php" >
	  <p> DOCENTE </p>
	  <p>Nombre 
	  <?php for($iespacio=0;$iespacio<=11;$iespacio++){  echo "&nbsp;";     } ?>
	    <input type="text" name="nombre" id="nombre">
	  </p>
	  <p>Apellido Paterno
	    
	    <input type="text" name="ap" id="ap">
	  </p>
	  <p>Apellido Materno
	    <input type="text" name="am" id="am">
	  </p>
	  <p>Grupo<?php for($iespacio=0;$iespacio<=17;$iespacio++){  echo "&nbsp;";     } ?>
	    <select name="grupo" id="grupo">
	      <option>1</option>
	      <option>2</option>
	      <option>3</option>
	      <option>4</option>
        </select>
	  </p>
	  <p>Materias <?php for($iespacio=0;$iespacio<=12;$iespacio++){  echo "&nbsp;";     } ?>
	    
	    <input name="m1" type="text" id="m1" size="5">
	    <input type="checkbox" name="checkbox" id="checkbox">
	    <input name="m2" type="text" id="m2" size="5">
	    <input type="checkbox" name="checkbox2" id="checkbox2">
	    <input name="m3" type="text" id="m3" size="5">
	    <input type="checkbox" name="checkbox3" id="checkbox3">
	  </p>
	  <p>Matricula<?php for($iespacio=0;$iespacio<=12;$iespacio++){  echo "&nbsp;";     } ?>
	    <input type="text" name="matricula" id="matricula">
      </p>
	  <p>Contraseña<?php for($iespacio=0;$iespacio<=8;$iespacio++){  echo "&nbsp;";     } ?>
	    <input type="text" name="password" id="password">
	  </p>
	  <p>
	    <input type="reset" name="reset" id="reset" value="Nuevo">
	    <input type="submit" name="submit" id="submit" value="Guardar">
	  </p>
	</form>
<p>&nbsp;</p>
</html>


