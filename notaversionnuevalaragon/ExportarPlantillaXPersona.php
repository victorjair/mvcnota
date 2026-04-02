<?php
include('encabezado.php')
?>
<form id="form1" method="post" action="GeneraPlantillaExcelXPersona.php" class="form">
<h1 align="left">NUMERO DE QUINCENA PARA EXPORTAR PLANTILLAS PARA CFDI</h1>
RFC<input type="text" name="rfc">
RFC HOMOCLAVE<input type="text" name="rfchomoclave">
<p align="left">&nbsp;</p>
<?php
include('select.php')
?>	
						

</h1>
<div align="center">
<input type="submit" name="Submit" value="ExportarPlantilla" />
</div>
</form>
								
<?php								
include('footer.php')
?>	
								