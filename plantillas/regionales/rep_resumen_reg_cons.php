<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
$curl	=	'';
if(isset($_REQUEST["region"]) && $_REQUEST["region"]!=''){
	$curl.="&region=".$_REQUEST["region"];
}
if(!empty($_REQUEST["prov"]) && $_REQUEST["prov"]!='T')
	$_filtro1 = substr($_REQUEST["prov"],0,4);
if(!empty($_REQUEST["dist"]) && $_REQUEST["dist"]!='T')
	$_filtro1 = $_REQUEST["dist"];

$_filtro2 = $_REQUEST["region"];

?>
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js" type="text/javascript"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js" type="text/javascript"></script>
<div align="center">
<form name="formulario" target="_self" action="rep_resumen_reg_cons.php" method="get">
<div align="center">
  <?  $txt_titulo="RESUMEN CONSEJEROS REGIONALES POR REGION";  ?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_cons.php");?>
</div>
<div align="center">
  <iframe id="ifrmubigeo" src="../provincias_x_region.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe>
</div>

<? if( !empty($_REQUEST["region"]) ){
	
			?>
<table align="center" class="borde_tabla">
<tr bgcolor="#CCCCCC">
  <td class="borde_celda" nowrap><div align="center" class="Arial 15 azul negrita">Provincias</div></td>
    <td class="borde_celda" nowrap><div align="center" class="Arial 15 azul negrita">Total <br>Actas</div></td>
  <td class="borde_celda" nowrap><div align="center" class="Arial 15 azul negrita">N° Actas<br>Contabilizadas</div></td>
  <td class="borde_celda" nowrap><div align="center" class="Arial 15 azul negrita">% Actas<br>Contabilizadas</div></td>
  <td class="borde_celda" nowrap><div align="center" class="Arial 15 azul negrita">N° Actas<br>Procesadas</div></td>
  <td class="borde_celda" nowrap><div align="center" class="Arial 15 azul negrita">% Actas<br>Procesadas</div></td>
</tr>
<? require("rep/rep_resumen_reg_cons_con.php");?>
<?php

$rs	=	consultar($conexion, $consulta1);
while($fila	=	extraer($rs)){
	$_tot_actas+=$fila["TOTAL_MESAS_HABIL"];
	
	$_tot_actas_compu+=$fila["TOT_ACTAS_COMPUTADAS"];
	$_tot_actas_proce+=$fila["TOT_ACTAS_PROCESADAS"];
	//$_tot_actas_obs+=$fila["TOT_ACTAS_OBS"];
		
?>
<tr>
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita"><?=$fila["T_DESC_PROV"]?></span></td>
    <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOTAL_MESAS_HABIL"],0,'.','')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_ACTAS_COMPUTADAS"],0,'.','')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_ACTAS_COMPUTADAS"],3,'.','')?></span></div></td>
    <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_ACTAS_PROCESADAS"],0,'.','')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
  <?=number_format($fila["PORC_ACTAS_PROCESADAS"],3,'.','')?></span></div></td>
</tr>
<?php 
} 
?>
<tr bgcolor="#CCCCCC">
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita">Totales:</span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_compu,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$_tot_actas_compu/(($_tot_actas==0)?1:$_tot_actas),3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_proce,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$_tot_actas_proce/(($_tot_actas==0)?1:$_tot_actas),3,'.',',')?></span></div></td>
</tr>
</table>

<? 
}


?>


<table width="95%" align="center">
<tr valign="middle">
  <td><div align="right"><a href="rep_agrupol_reg_cons.php" class="ubigeo" <?=barra_estado()?> ><span class="arial_contenido_negrita">Lista completa de resultados</span> <img src="../../imagenes/site/lupa.gif" border="0"><span class="ubiactual">*</span></a></div></td></tr>
</table>
<br>

<br>
<span class="ubiactual"><b>*	&nbsp;&nbsp;Para encontrar mas información de la elección en diferentes lugares del Perú hacer click en el enlace de lista completa de resultados , o en el menú resultados en votos.</b>
<br>
</span>
<span class="ubiactual" style="display:none"><b>*	&nbsp;&nbsp;La ONPE sigue a la espera de las resoluciones pendientes de los JEE y del JNE para llegar al 100% en actas computadas.</b>
<br>
</span>

<input type="hidden" name="region">
<input type="hidden" name="prov">
<input type="hidden" name="dist">
</form>
<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>