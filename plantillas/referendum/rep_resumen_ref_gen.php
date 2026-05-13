<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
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
  <?  $txt_titulo="RESUMEN";?>
  <? include ("../referendum/encabezado_reporte.php");?>
  <? include ("../referendum/encabezado_avance.php");?>
</div>
<?php  include("../referendum/rep/rep_resumen_ref_con.php");
$rs	=	consultar($conexion, $consulta1);		
if($fila	=	extraer($rs)){
	$_telec_habil		=	$fila["TOTAL_ELEC_HABIL"];
	$_tmesas_asig		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_no_obs		=	$fila["TOT_ACTAS_SIN_OBS"];
	$_pactas_proc		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_nelec_habil		=	$fila["NELEC_HABIL_COMPU"];
	$_pactas_no_proc	=	100 - number_format($_pactas_proc,3,'.','');
	$_tactas_obs_ref		=	$fila["TOT_ACTAS_OBS"];
	$_tot_vvalidos_ref		=	$fila["TOTVOTOS_VL"];
	$_tot_vblanco_ref		=	$fila["TOTVOTOS_BL"];
	$_tot_vnulo_ref			=	$fila["TOTVOTOS_NL"];
	$_tot_vimpug_ref		=	$fila["TOTVOTOS_IM"];	
}		
$rs2	=	consultar($conexion, $consulta2);
if($fila	=	extraer($rs2)){//mod 19072010 meaa agregado
	$_tot_part_ref			=	$fila["TOT_PARTICIPACION"];//mod 20072010 meaa agregado
	$_tot_ausent_ref		=	$fila["TOT_AUSENTISMO"];//mod 20072010 meaa agregado
	$_tot_elect_ref			=	$fila["TOT_ELECTORES"];//mod 20072010 meaa agregado
	$_porc_part_ref			=	$fila["PORC_PARTICIPACION_TOT"];//mod 20072010 meaa agregado
	$_porc_ausent_ref		=	$fila["PORC_AUSENTISMO_TOT"];//mod 20072010 meaa agregado
	$_porc_tot_ref			=	$fila["PORC_TOTAL"];//mod 20072010 meaa agregado
}
$rs3	=	consultar($conexion, $consulta3);		
if($fila	=	extraer($rs3)){
	$_telec_habil_ext		=	$fila["TOTAL_ELEC_HABIL"];
	$_tmesas_asig_ext		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_no_obs_ext		=	$fila["TOT_ACTAS_SIN_OBS"];
	$_pactas_proc_ext		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_nelec_habil_ext		=	$fila["NELEC_HABIL_COMPU"];
	$_pactas_no_proc_ext	=	100 - number_format($_pactas_proc_ext,3,'.','');
	$_tactas_obs_ext		=	$fila["TOT_ACTAS_OBS"];
	$_tot_vvalidos_ext		=	$fila["TOTVOTOS_VL"];
	$_tot_vblanco_ext		=	$fila["TOTVOTOS_BL"];
	$_tot_vnulo_ext			=	$fila["TOTVOTOS_NL"];
	$_tot_vimpug_ext		=	$fila["TOTVOTOS_IM"];	
}		
$rs4	=	consultar($conexion, $consulta4);
if($fila	=	extraer($rs4)){//mod 19072010 meaa agregado
	$_tot_part_ext			=	$fila["TOT_PARTICIPACION"];//mod 20072010 meaa agregado
	$_tot_ausent_ext		=	$fila["TOT_AUSENTISMO"];//mod 20072010 meaa agregado
	$_tot_elect_ext			=	$fila["TOT_ELECTORES"];//mod 20072010 meaa agregado
	$_porc_part_ext			=	$fila["PORC_PARTICIPACION_TOT"];//mod 20072010 meaa agregado
	$_porc_ausent_ext		=	$fila["PORC_AUSENTISMO_TOT"];//mod 20072010 meaa agregado
	$_porc_tot_ext			=	$fila["PORC_TOTAL"];//mod 20072010 meaa agregado
}
?>

<br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
<tr>
<td class="borde_celda" align="center"  bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita">Resumen de Avance de Escrutinio</span></td>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Perú</span></td>
<td class="borde_celda" align="center"  bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Extranjero</span></td>
</tr>
<tr>
<td class="borde_celda" align="left" ><span class="arial 15 azul negrita">Total de Mesas</span></td>
<td class="borde_celda" align="right" ><span class="arial 15 negrita"><?=number_format($_tmesas_asig,0,'.',',')?></span></td>
<td class="borde_celda" align="right" ><span class="arial 15 negrita"><?=number_format($_tmesas_asig_ext,0,'.',',')?></span></td>
</tr>
<tr>
<td class="borde_celda" align="left" width="300"><span class="arial 15 azul negrita" >Total de Actas no observadas</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_no_obs,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_no_obs_ext,0,'.',',')?></span></td>
</tr>
<tr>
<td class="borde_celda" align="left" width="300"><span class="arial 15 azul negrita" >Total de Actas observadas</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_obs_ref,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_obs_ext,0,'.',',')?></span></td>
</tr>
<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">% de Actas Procesadas</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_pactas_proc,3,'.','')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_pactas_proc_ext,3,'.','')?></span></td>
</tr>
<tr>
<td class="borde_celda" align="left" ><span class="arial 15 azul negrita">% de Actas Por Procesar</span></td>
<td class="borde_celda" align="right" width="150"><span class="arial 15 negrita"><?=number_format($_pactas_no_proc,3,'.','')?></span></td>
<td class="borde_celda" align="right" width="150"><span class="arial 15 negrita"><?=number_format($_pactas_no_proc_ext,3,'.','')?></span></td>
</tr>
</table>
<br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
<tr><td class="borde_celda" align="center"  bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita">Participación Ciudadana  </span></td>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Perú</span></td>
<td class="borde_celda" align="center"  bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Extranjero</span></td>
	
<tr>
<td class="borde_celda" align="left" width="300"><span class="arial 15 azul negrita">Total de Electores</span></td>    
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_nelec_habil,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_nelec_habil_ext,0,'.',',')?></span></td>
</tr>
<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Ciudadanos que votaron</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_part_ref,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15  negrita"><?=number_format($_tot_part_ext,0,'.',',')?></span></td></tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Ausentismo</span></td>
<td class="borde_celda" align="right"><span class="arial 15  negrita"><?=number_format($_tot_ausent_ref,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_ausent_ext,0,'.',',')?></span></td></tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">%Participación</span></td>
<td class="borde_celda" align="right" width="150"><span class="arial 15  negrita"><?=number_format($_porc_part_ref,3,'.','')?></span></td>
<td class="borde_celda" align="right" width="150"><span class="arial 15 negrita"><?=number_format($_porc_part_ext,3,'.','')?></span></td>
</tr>
<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">%Ausentismo</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_porc_ausent_ref,3,'.','')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_porc_ausent_ext,3,'.','')?></span></td></tr>
</table>
<br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">

<tr>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita">Votos</span><br></td>  
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Perú</span></td>
<td class="borde_celda" align="center"  bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Extranjero</span></td>
</tr>
<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Votos Válidos</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vvalidos_ref,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vvalidos_ext,0,'.',',')?></span></td>
</tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Votos Blancos</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vblanco_ref,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vblanco_ext,0,'.',',')?></span></td>
</tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Votos Nulos</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vnulo_ref,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vnulo_ext,0,'.',',')?></span></td>
</tr>

<tr>
<td class="borde_celda" align="left" width="300"><span class="arial 15 azul negrita">Votos Impugnados</span></td>
<td class="borde_celda" align="right" width="150"><span class="arial 15 negrita"><?=number_format($_tot_vimpug_ref,0,'.',',')?></span></td>
<td class="borde_celda" align="right" width="150"><span class="arial 15 negrita"><?=number_format($_tot_vimpug_ext,0,'.',',')?></span></td>
</tr>
</table>         
<span class="ubiactual" style="display:none"><b>*	&nbsp;&nbsp;La ONPE sigue a la espera de las resoluciones pendientes de los JEE y del JNE para llegar al 100% en actas computadas.</b>
<br>
</span>
<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>
