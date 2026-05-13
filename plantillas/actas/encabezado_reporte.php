<?php
switch($_filtro2){
	case 1  : $_titulo = 'Elección Regional';break;
	case 2  : $_titulo = 'Elección Municipal Provincial';break;
	case 3  : $_titulo = 'Elección Municipal Distrital';break;
	default : $_titulo = 'Elecciones Regionales, Elecciones Municipales y Referéndum 2010';break;
}
//Cambio Jacqueline 2010/07/23
$_titulo = 'Elecciones Regionales,<br>Elecciones Municipales y Referéndum 2010';
?>
<table border="0" align="center">
<tr>
 <td><div align="center" style="border:0px "><strong><font color="#1D539A" face="Arial, Helvetica, sans-serif"><?=$_titulo?></font></strong></div></td>
</tr>
<?php 
if($txt_titulo!=''){ 
?>
<tr>
 <td><div align="center" class="encabezado"><?=$txt_titulo?></div></td>
</tr> 
<?
}
?>
</table>