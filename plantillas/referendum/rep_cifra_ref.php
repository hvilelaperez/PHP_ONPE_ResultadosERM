<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<?php
$curl	=	'';
if(isset($_REQUEST["dpto"]) && $_REQUEST["dpto"]!=''){
	$curl.="&dpto=".$_REQUEST["dpto"];
	switch($_REQUEST["dpto"]){
		case "T": $_filtro1="";break;//TODOS LOS DPTOS Y EL CALLAO
		default : $_filtro1=substr($_REQUEST["dpto"],0,2);break;//SOLO EL SELECCIONADO
	}
}
if(isset($_REQUEST["prov"]) && $_REQUEST["prov"]!=''){
	$curl.="&prov=".$_REQUEST["prov"];
	switch($_REQUEST["prov"]){
		case "T": $_filtro1=substr($_REQUEST["dpto"],0,2);break;//TODOS LAS PROV DE UN DPTO
		default : $_filtro1=substr($_REQUEST["prov"],0,4);break;//SOLO EL SELECCIONADO
	}
}
if(isset($_REQUEST["dist"]) && $_REQUEST["dist"]!=''){
	$curl.="&dist=".$_REQUEST["dist"];
		switch($_REQUEST["dist"]){
		case "T": $_filtro1=substr($_REQUEST["prov"],0,4);break;//TODOS LOS DIST DE UNA PROV 
		default : $_filtro1=$_REQUEST["dist"];break;//SOLO EL SELECCIONADO
	}
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Elecciones Regionales, Municipales y Referendum 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js"></script>
<form name="formulario" target="_self" action="../referendum/rep_cifra_mun.onpe" method="get">
<div align="center">
  <?  $txt_titulo="CIFRA REPARTIDORA MUNICIPALES";?>
  <? include ("../referendum/encabezado_reporte.onpe");?>
  <?php 
  if(isset($_REQUEST["prov"]) && $_REQUEST["prov"]!='' && $_REQUEST["prov"]!='T' && ($_REQUEST["dist"]=='T' || $_REQUEST["dist"]=='' ) ){
  		include ("../referendum/encabezado_avance_prov.onpe");
  }		
  ?>
  <?php
  if(isset($_REQUEST["dist"]) && $_REQUEST["dist"]!='' && $_REQUEST["dist"]!='T' ){
		include ("../referendum/encabezado_avance_dist.onpe");
  }		
  ?>
</div>
<div align="center"><iframe id="ifrmubigeo" src="../ubigeo_cifra_mun.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe></div>

<br>
<!----------------------------------------------------------------------->
<?php
if( !empty($_REQUEST["dpto"]) && !empty($_REQUEST["prov"])  ){
?>
<table align="center" class="borde_tabla">
<tr bgcolor="#CCCCCC">
  <td colspan="3" height="35" class="borde_celda" nowrap><div align="center" class="arial 14 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 14 negrita azul">Votos Válidos</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 14 negrita azul">Alcalde</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 14 negrita azul">Regidores</div></td>
</tr>
<?php
if($_REQUEST["dist"]=='T'){
	$_ubigeo = $_REQUEST["prov"];
}else{
	$_ubigeo = $_REQUEST["dist"];
}	
?>
<? include("../referendum/rep/rep_cifra_mun_con.onpe");?>
<?
if($_REQUEST["dist"]=='T'){
	$_consulta = $consulta1;
}else{
	$_consulta = $consulta2;
}	

$rs	=	consultar($conexion, $_consulta);		
while($fila	=	extraer($rs)){
$_tot_votos  = $_tot_votos  + $fila["NTOT_VOTOS"];
$_tot_alcalde  = $_tot_alcalde + $fila["ALCALDE"];
$_tot_regidores =  $_tot_regidores  + $fila["REGIDORES"];
?>
<tr>
  <td class="borde_celda" style="border-right-style:none" nowrap><span class="arial 14 negrita" nowrap><?=$fila["TDESC_AGRUPOL"]?></span></td>
  <td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap><div align="center"><!--<img src="../../imagenes/logospp/icono1.gif<?php //=$_tnomb_imagen_agrupol?>" height="30" width="30" border="0" align="absmiddle">--></div></td>
  <td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap><div align="center"><!--<img src="<?=$_tnomb_imagen_cand?>"    height="50" border="1" align="absmiddle">--></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 14 negrita"><?=number_format($fila["NTOT_VOTOS"],0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 14 negrita"><?=number_format($fila["ALCALDE"],0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 14 negrita"><?=number_format($fila["REGIDORES"],0,'.',',')?></span></div></td>
</tr>
<?php 
} 
?>

<tr bgcolor="#cccccc">
  <td colspan="3" bgcolor="#cccccc" class="borde_celda" nowrap height="35"><span class="arial 14 negrita azul">Totales: </span></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 14 negrita azul"><?=number_format($_tot_votos,0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 14 negrita azul"><?=number_format($_tot_alcalde,0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 14 negrita azul"><?=number_format($_tot_regidores,0,'.',',')?></span></div></td>
</tr>
</table>
<!----------------------------------------------------------------------->
<br>
<span class="ubiactual"><b>*	&nbsp;&nbsp;Esta información esta sujeta a cambios hasta no completar el 100% del cómputo.</b>
<?php
}
?>
<input type="hidden" name="dpto">
<input type="hidden" name="prov">
<input type="hidden" name="dist">
</form>
<br><br>
<?php cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>