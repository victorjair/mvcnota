<?php
include('encabezado.php')
?>
<form id="form1" method="post" action="GeneraPlantillaExcel.php" class="form">
<h1 align="left">NUMERO DE QUINCENA PARA EXPORTAR PLANTILLAS PARA CFDI</h1>
<p align="left">&nbsp;</p>
						
						
<?php
include('select.php')
?>
<div align="center">
<input type="submit" name="Submit" value="ExportarPlantilla" />
</div>
</form>
<?php								
include('footer.php')
?>	
	
					