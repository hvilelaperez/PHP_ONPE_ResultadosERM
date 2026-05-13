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
<title>Elecciones Regionales y municipales 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js"></script>
<div align="center">
  <?  $txt_titulo="PARTICIPACIÓN Y AUSENTISMO POR CIUDAD"; $flag_ext='S'; ?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance.php");?>
</div>
<br>
<!--<table cellpadding="0" cellspacing="0" border="0" align="center">
	<tr>
	 <td align="center"><a href="rep_part_prov_det_gen.onpe?eleccion=1&ubigeo=<?=$_REQUEST["ubigeo"]?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" target="_self" class="ubigeo">Elección Regional</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center"><a href="rep_part_prov_det_gen.onpe?eleccion=2&ubigeo=<?=$_REQUEST["ubigeo"]?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" target="_self" class="ubigeo">Elección Municipal Provincial</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center"><a href="rep_part_prov_det_gen.onpe?eleccion=3&ubigeo=<?=$_REQUEST["ubigeo"]?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" target="_self" class="ubigeo">Elección Municipal Distrital</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	</tr>
</table>-->
<table border="0" align="center">
  <tr>
     <td class="arial_contenido" align="left" valign="bottom">Continente: <span class="arial_contenido_negrita"><?=$_REQUEST["_nomb_dpto"]?></span><span class="arial_contenido">&gt;&nbsp;Pais:&nbsp;</span><span class="arial_contenido_negrita"><?=$_REQUEST["_nomb_prov"]?></span></td>
  </tr>
  <tr>
    <td class="arial_contenido" align="center">
	<table  class="borde_tabla" border="0" cellpadding="0" cellspacing="0" width="100%">
      <tr bgcolor="#CCCCCC">
        <td rowspan="2" align="center" class="borde_celda"><span class="azul12 negrita">CIUDAD</span></td>
        <td colspan="2" align="center" class="borde_celda"><span class="azul12 negrita">PARTICIPACIÓN</span></td>
        <td colspan="2" class="borde_celda" align="center" nowrap><span class="azul12 negrita">AUSENTISMO</span></td>
        <td rowspan="2" align="center" nowrap class="borde_celda"><span class="azul12 negrita">ELECTORES<br>HÁBILES</span></td>
        <td rowspan="2" align="center" nowrap class="borde_celda"><span class="azul12 negrita">DETALLE<br>GRAFICADO</span></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td class="borde_celda" align="center" valign="bottom"><span class="azul12 negrita">Asistentes</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">%<br>Asistentes</span></td>
        <td class="borde_celda" align="center" valign="bottom"><span class="azul12 negrita">Ausentes</span></td>
        <td class="borde_celda" align="center"><span class="azul12 negrita">%<br>Ausentes</span></td>
        </tr>
<?php require ("rep/rep_part_pais_det_gen_con.php"); ?>
<?php 
$rs1	=	consultar($conexion, $consulta1);
while($fila1	=	extraer($rs1)){
		$_cod_ubigeo			=	$fila1["CCODI_UBIGEO"];
		$_desc_ubigeo			=	$fila1["TDESC_UBIGEO"];
		$_tot_participacion		=	$fila1["TOT_PARTICIPACION"];
		$_porc_participacion	=	$fila1["PORC_PARTICIPACION"];
		$_tot_ausentismo		=	$fila1["TOT_AUSENTISMO"];
		$_porc_ausentismo		=	(($fila1["TOT_PARTICIPACION"]+$fila1["TOT_AUSENTISMO"])==0)?0:number_format(100-$fila1["PORC_PARTICIPACION"],3,'.','');
		$_tot_electores			=	$fila1["TOT_ELECTORES"];
		$_porc_electores		=	$fila1["PORC_TOTAL"];
?>
      <tr>
        <td class="borde_celda" align="left" nowrap><span class="arial_contenido"><?=$_desc_ubigeo?></span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido"><?=number_format($_tot_participacion,0,'.',',')?></span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido"><?=number_format($_porc_participacion,3,'.',',')?>%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido"><?=number_format($_tot_ausentismo,0,'.',',')?></span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido"><?=number_format($_porc_ausentismo,3,'.',',')?>%</span></td>
        <td class="borde_celda" align="center" nowrap><span class="arial_contenido"><?=number_format($_tot_electores,0,'.',',')?></span></td>
        <td class="borde_celda" align="center" nowrap><a href="rep_part_ciudad_gen.php?eleccion=<?=$_REQUEST["eleccion"]?>&ubigeo=<?=$_cod_ubigeo?>&_nomb_dist=<?=$_desc_ubigeo?>&_nomb_dpto=<?=$_REQUEST["_nomb_dpto"]?>&_nomb_prov=<?=$_REQUEST["_nomb_prov"]?>" target="_self" <?=barra_estado()?> ><img src="../../imagenes/site/lupa.gif" border="0"></a></td>
      </tr>
<?php
}
?>
    </table></td>
  </tr>
</table>
</body>
<?php cerrar($conexion);?>
</html>
<?php require ("../../config/end_cache.onpe"); ?>