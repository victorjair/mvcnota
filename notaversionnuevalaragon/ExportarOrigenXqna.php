<?php
include('encabezado.php')
?>
        <form id="form1" method="post" action="GeneraOrigenExcel.php" class="form">
        <h1 align="left">NUMERO DE QUINCENA PARA EXPORTAR ESTADO DE ORIGEN</h1>
        <p align="left">&nbsp;</p>
        
		
<?php
include('select.php')
?>
            <div align="center">
             <input type="submit" name="Submit" value="Exportar Edo. de origen" />
            </div>
            </form>
      
<?php								
include('footer.php')
?>
