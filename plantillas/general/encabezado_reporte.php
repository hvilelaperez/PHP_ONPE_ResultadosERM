
<table border="0" align="center">

 <!--<tr><td><div align="center" style="border:0px "><strong><font color="#1D539A" face="Arial, Helvetica, sans-serif">Elecciones Regionales 2010<br> Elecciones Municipales 2010<br> Referéndum 2010</font></strong></div></td>
</tr>-->

<?php 
if($flag_ext=='S'){
?>
<tr><td><div align="center" style="border:0px "><strong><font color="#1D539A" face="Arial, Helvetica, sans-serif">Referéndum Nacional 2010</font></strong></div></td>
</tr>
<?php
}else{
?>
 <tr><td><div align="center" style="border:0px "><strong><font color="#1D539A" face="Arial, Helvetica, sans-serif">Elecciones Regionales,<br>Elecciones Municipales y Referéndum 2010</font></strong></div></td>
</tr>
<?php
}
?>

<?php 
if($txt_titulo!=''){ 
?>
<tr>
 <td height="20"><div align="center" class="encabezado"><?=$txt_titulo?></div></td>
</tr> 
<?
}
?>
</table>