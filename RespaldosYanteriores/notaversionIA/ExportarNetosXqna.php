<?php
include('encabezado.php')
?>
      <h1>NUMERO DE QUINCENA PARA EXPORTAR NETOS CON PLAN</h1>
      <form id="form1" method="post" action="GeneraHojaiNetosCPExcel.php" class="form">
        <p align="left">&nbsp;</p>
       


<?php
include('select.php')
?>
        
            <div align="center">
            <input type="submit" name="Submit" value="ExportarNetos" />
            </label>
            </form>
            </div>
  
  
<?php								
include('footer.php')
?>