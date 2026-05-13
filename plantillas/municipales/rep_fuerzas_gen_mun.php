<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";								//DEFINIMOS EL RS
$_filtro2 = 4;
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
  <?  $txt_titulo="DISTRIBUCION DE ORGANIZACIONES POLITICAS";?>
  <?   include ("../regionales/encabezado_reporte.php");?>
  <?   include ("../regionales/rep/rep_fuerzas_gen_reg_con.php");?>
</div>
<br>
<br>
<?php
	$rs			=	consultar($conexion, $consulta_prov);		
	if($fila	=	extraer($rs)){
		$_pactas_comp_prov	=	$fila["PORC"];
	}else{
		$_pactas_comp_prov	=	"0.000";
	}
	$rs			=	consultar($conexion, $consulta_dist);			
	if($fila	=	extraer($rs)){
		$_pactas_comp_dis	=	$fila["PORC"];
	}else{
		$_pactas_comp_dis	=	"0.000";
	}

?>
<table align="center" class="borde_tabla" cellpadding="0" cellspacing="0">
<tr>
  <td height="30" nowrap>&nbsp;</td>
  <td colspan="2" bgcolor="#CCCCCC" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Al <?=number_format($_pactas_comp_prov,3,'.',',')?> % de<br> actas contabilizadas</div></td>
  <td colspan="2" bgcolor="#CCCCCC" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Al <?=number_format($_pactas_comp_dis,3,'.',',')?> % de<br> actas contabilizadas</div></td>
  </tr>
<tr bgcolor="#CCCCCC">
  <td height="30" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">N° Alcaldías<br>Provinciales</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">%</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">N° Alcaldías<br>Distritales</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">%</div></td>

</tr>
<?php
$rs	=	consultar($conexion, $consulta1);		
while($fila	=extraer($rs)){
$tot_pro+=$fila["TOT_PRO"];
$tot_dis+=$fila["TOT_DIS"];

?>
<tr>
  <td class="borde_celda" style="padding:6px" nowrap><div align="left"><span class="arial 16 negrita"><?=$fila["TDESC_TIPO"]?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=$fila["TOT_PRO"]?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_PRO"],3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_DIS"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_DIS"],3,'.',',')?></span></div></td>
</tr>
<?php
	}
	/*else{
		$_otros_prov2 += $fila["PROVINCIAL"];
		$_otros_dis2 += $fila["DISTRITAL"];
		//$_porc_pre2 += $fila["PORC_PROV"];
		//$_otros_dis2 += $fila["PORC_DIST"];
		
	}*/
	


?>
<tr>
  <td class="borde_celda" style="padding:6px" nowrap><span class="arial 16 negrita">Otros</span>&nbsp;&nbsp;</td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($T,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_porc_pre2,3,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_dis2,0,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_dis2,3,'.',',')?>
  </span></div></td>
</tr>
<tr bgcolor="#CCCCCC">
  <td class="borde_celda" style="padding:6px" nowrap><span class="arial 16 negrita">Totales:</span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($tot_pro,0,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">100.000</span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($tot_dis,0,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">100.000</span></div></td>
  </tr>
</table>
<br>
<br>
<span class="ubiactual"><b>*	&nbsp;&nbsp;Esta información esta sujeta a cambios hasta no completar el 100% del cómputo.</b>
<br>
</span>
<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>