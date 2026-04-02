<?php
include('encabezado.php')
?>

<form id="form1" method="post" action="GeneraValidacionesExcel.php" class="form">
<h1 align="left">NUMERO DE QUINCENA PARA EXPORTAR VALIDACIONES</h1>
<?php
include('select.php')
?>					
					
<div align="center">
<input type="submit" name="Submit" value="ExportarValidaciones" />
</div>
</form>
								
<?php
include('footer.php')
?>	
								
								