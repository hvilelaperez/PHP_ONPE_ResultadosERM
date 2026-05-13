<?php //require ("../../librerias/expira.onpe"); ?>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
//$_filtro2 = 2;//$_REQUEST["eleccion"];
$_filtro1 = $_REQUEST["ubigeo"];
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script language="javascript" src="../../javascript/general.js"></script>
<title>Elecciones Regionales y Elecciones Municipales - Referéndum 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js"></script>
</head>
<body>
<script language="javascript" src="../../javascript/seguridad_body.js"></script>
<div align="center">
  <?  $txt_titulo="PARTICIPACIÓN Y AUSENTISMO TOTAL NACIÓN"; ?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance.php");?>
</div>
<br>
<?php

require ("rep/rep_part_total_gen_con.php");

$_tot_participacion		=	0;
$_porc_participacion	=	0;
$_tot_ausentismo		=	0;
$_porc_ausentismo		=	0;
$_tot_electores			=	0;
$_porc_electores		=	0;

$rs1	=	consultar($conexion, $consulta1);		
$rs2	=	consultar($conexion, $consulta2);	
if($fila	=	extraer($rs1)){
	$_tot_participacion_ext		=	$fila["PARTICIPACION_EXT"];
	$_tot_ausentismo_ext		=	$fila["AUSENTISMO_EXT"];
	$_tot_electores_ext		=	$fila["NELEC_HABIL_EXT"];
}
if($fila	=	extraer($rs2)){
	$_tot_participacion_nac		=	$fila["PARTICIPACION_NAC"];
	$_tot_ausentismo_nac	=	$fila["AUSENTISMO_NAC"];
	$_tot_electores_nac		=	$fila["NELEC_HABIL_NAC"];
}
$_tot_electores=$_tot_electores_ext	+ $_tot_electores_nac	;

$_tot_participacion		=	$_tot_participacion_ext+$_tot_participacion_nac;
$_tot_ausentismo		=	$_tot_ausentismo_ext+$_tot_ausentismo_nac;
$_porc_participacion	=	100*$_tot_participacion/(($_tot_electores==0)?1:$_tot_electores);
$_porc_ausentismo		=	($_tot_participacion+$_tot_ausentismo==0)?0:(100-$_porc_participacion);

	$_porc_electores		=	100*($_tot_participacion+$_tot_ausentismo)/(($_tot_electores==0)?1:$_tot_electores);
?>
<!--<table cellpadding="0" cellspacing="0" border="0" align="center">
	<tr>
	 <td align="center"><a href="rep_part_nacion_gen.onpe?eleccion=1&ubigeo=<?=$_REQUEST["ubigeo"]?>" target="_self" class="ubigeo">Elección Regional</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center"><a href="rep_part_nacion_gen.onpe?eleccion=2&ubigeo=<?=$_REQUEST["ubigeo"]?>" target="_self" class="ubigeo">Elección Municipal Provincial</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center"><a href="rep_part_nacion_gen.onpe?eleccion=3&ubigeo=<?=$_REQUEST["ubigeo"]?>" target="_self" class="ubigeo">Elección Municipal Distrital</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	</tr>
</table>-->
<table border="0" align="center">
  <tr>
    <td colspan="2" class="arial_contenido" align="center">
<?php 
if($_tot_participacion==0 && $_tot_ausentismo==0){
?>
	<img src="../../imagenes/site/empty.gif" border="1" width="710" height="350">
<?php
}else{
?>	
	<iframe id="imagen" src="graf/rep_part_nacion_gen_img.php?_tot_participacion=<?=$_tot_participacion?>&_tot_ausentismo=<?=$_tot_ausentismo?>" frameborder="0" width="710" height="350" scrolling="no" marginheight="0" marginwidth="0"></iframe>
<?php 
} 
?>	
	</td>
  </tr>
  <tr>
    <td class="arial_contenido" colspan="2" align="center">
	<table  class="borde_tabla" border="0" cellpadding="0" cellspacing="0" width="96%">
      <tr bgcolor="#CCCCCC">
        <td colspan="2" class="borde_celda" align="center"><span class="azul15 negrita">PARTICIPACIÓN</span></td>
        <td colspan="2" class="borde_celda" align="center" nowrap><span class="azul15 negrita">AUSENTISMO</span></td>
        <td colspan="2" class="borde_celda" align="center" nowrap><span class="azul15 negrita">TOTALES</span></td>
        </tr>
      <tr bgcolor="#CCCCCC">
        <td class="borde_celda" align="center"><span class="azul15 negrita">Total<br>Asistentes</span></td>
        <td class="borde_celda" align="center"><span class="azul15 negrita">% Total<br>Asistentes</span></td>
        <td class="borde_celda" align="center"><span class="azul15 negrita">Total<br>Ausentes</span></td>
        <td class="borde_celda" align="center"><span class="azul15 negrita">% Total<br>Ausentes</span></td>
        <td class="borde_celda" align="center"><span class="azul15 negrita">Electores<br>Hábiles</span></td>
        <td class="borde_celda" align="center"><span class="azul15 negrita">% Total</span></td>
        </tr>
      <tr>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido14"><?=number_format($_tot_participacion,0,'.',',')?></span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido14"><?=number_format($_porc_participacion,3,'.',',')?>%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido14"><?=number_format($_tot_ausentismo,0,'.',',')?></span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido14"><?=number_format($_porc_ausentismo,3,'.',',')?>%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido14"><?=number_format($_tot_electores,0,'.',',')?></span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido14"><?=number_format($_porc_electores,3,'.',',')?>%</span></td>
      
    <tr>
    <td align="left" nowrap><a href="rep_part_extranjero_gen.php?eleccion=<?=$_REQUEST["eleccion"]?>"  target="_self" <?=barra_estado()?> class="nosubrayado">Participacion Ciudadana Extranjero</a></span></td>
    <td></td><td></td><td></td><td></td>
     <td align="right"  nowrap><a href="rep_part_nacion_gen.php?eleccion=<?=$_REQUEST["eleccion"]?>"  target="_self" <?=barra_estado()?> class="nosubrayado">Participacion Ciudadana en el Territorio Nacional </a></span></td>
  </tr>
    </table>
  </tr>
 <!-- <tr>
    <td align="left" class="arial_contenido" nowrap>&nbsp;</td>
    <td align="right" class="arial_contenido" nowrap><a href="rep_part_nacion_det_gen.php?eleccion=<?//=$_REQUEST["eleccion"]?>" class="ubigeo" target="_self" <?//=barra_estado()?> >Detalle&nbsp;<img src="../../imagenes/site/lupa.gif" border="0"></a></td>
  </tr>-->
</table>
<br>
</body>
<?php cerrar($conexion);?>
</html>
<?php require ("../../config/end_cache.onpe"); ?>