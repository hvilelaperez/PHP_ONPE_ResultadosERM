<?php //require ("../../librerias/expira.onpe"); ?>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
//$_filtro2 = 2;//$_REQUEST["eleccion"];
$_filtro1 = substr($_REQUEST["ubigeo"],0,4);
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
  <?  $txt_titulo="PARTICIPACIÓN Y AUSENTISMO POR PAIS";  $flag_ext='S';  ?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance.php");?>
</div>
<?php

require ("rep/rep_part_pais_gen_con.php");

$_tot_participacion		=	0;
$_porc_participacion	=	0;
$_tot_ausentismo		=	0;
$_porc_ausentismo		=	0;
$_tot_electores			=	0;
$_porc_electores		=	0;

$rs	=	consultar($conexion, $consulta1);		
if($fila	=	extraer($rs)){
	$_tot_participacion		=	$fila["PARTICIPACION"];
	$_porc_participacion	=	$fila["PORC_PARTI"];
	$_tot_ausentismo		=	$fila["AUSENTISMO"];
	$_porc_ausentismo		=	(($fila["PARTICIPACION"]+$fila["AUSENTISMO"])==0)?0:number_format(100-$fila["PORC_PARTI"],3,'.','');
	$_tot_electores			=	$fila["NELEC_HABIL"];
	$_porc_electores		=	$fila["PORC_TOTAL"];
}
?>
<!--<table cellpadding="0" cellspacing="0" border="0" align="center">
	<tr>
	 <td align="center" nowrap="nowrap"><a href="rep_part_prov_gen.onpe?eleccion=1&ubigeo=<?=$_REQUEST["ubigeo"]?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" target="_self" class="ubigeo">Elección Regional</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center" nowrap="nowrap"><a href="rep_part_prov_gen.onpe?eleccion=2&ubigeo=<?=$_REQUEST["ubigeo"]?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" target="_self" class="ubigeo">Elección Municipal Provincial</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center" nowrap="nowrap"><a href="rep_part_prov_gen.onpe?eleccion=3&ubigeo=<?=$_REQUEST["ubigeo"]?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" target="_self" class="ubigeo">Elección Municipal Distrital</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	</tr>
</table>-->
<table border="0" align="center">
  <tr>
     <td class="arial_contenido" align="left" valign="bottom" colspan="2">Continente: <span class="arial_contenido_negrita"><?=$_REQUEST["_nomb_dpto"]?></span><span class="arial_contenido">&gt;&nbsp;País:&nbsp;</span><span class="arial_contenido_negrita"><?=$_REQUEST["_nomb_prov"]?></span></td>
  </tr>
  <tr>
    <td colspan="2" class="arial_contenido" align="center">
<?php 
if($_tot_participacion==0 && $_tot_ausentismo==0){
?>
	<img src="../../imagenes/site/empty.gif" border="1" width="710" height="350">
<?php
}else{
?>	
	<iframe id="imagen" src="graf/rep_part_extranjero_gen_img.php?_tot_participacion=<?=$_tot_participacion?>&_tot_ausentismo=<?=$_tot_ausentismo?>" frameborder="0" width="710" height="350" scrolling="no" marginheight="0" marginwidth="0"></iframe>
<?php 
} 
?>	</td>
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
        </tr>
    </table></td>
  </tr>
  <tr>
    <td align="left" class="arial_contenido" nowrap>&nbsp;</td>
    <td align="right" class="arial_contenido" nowrap><a href="rep_part_pais_det_gen.php?eleccion=<?=$_REQUEST["eleccion"]?>&ubigeo=<?=$_REQUEST["ubigeo"]?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" class="ubigeo" target="_self" <?=barra_estado()?> >Detalle&nbsp;<img src="../../imagenes/site/lupa.gif" border="0"></a></td>
  </tr>
</table>
<br>
</body>
<?php cerrar($conexion);?>
</html>
<?php require ("../../config/end_cache.onpe"); ?>