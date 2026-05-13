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
  <?  $txt_titulo="DISTRIBUCIÓN DE LAS FUERZAS POLÍTICAS";?>
  <? include ("encabezado_reporte.onpe");?>
  <? include ("rep/rep_fuerzas_gen_con.php");?>
</div>
<br>
<br>
<?php
	$rs			=	consultar($conexion, $consulta_reg);		
	if($fila	=	extraer($rs)){
		$_pactas_comp_reg	=	$fila["PORC"];
	}else{
		$_pactas_comp_reg	=	"0.000";
	}
	$rs			=	consultar($conexion, $consulta_prov);			
	if($fila	=	extraer($rs)){
		$_pactas_comp_prov	=	$fila["PORC"];
	}else{
		$_pactas_comp_prov	=	"0.000";
	}
	$rs			=	consultar($conexion, $consulta_dist);		
	if($fila	=	extraer($rs)){
		$_pactas_comp_dist	=	$fila["PORC"];
	}else{
		$_pactas_comp_dist	=	"0.000";
	}
?>
<table align="center" class="borde_tabla" cellpadding="0" cellspacing="0">
<tr>
  <td height="30" nowrap>&nbsp;</td>
  <td colspan="2" bgcolor="#CCCCCC" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Al <?=number_format($_pactas_comp_reg,3,'.',',')?> % de<br> actas computadas</div></td>
  <td colspan="2" bgcolor="#CCCCCC" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Al <?=number_format($_pactas_comp_prov,3,'.',',')?> % de<br> actas computadas</div></td>
  <td colspan="2" bgcolor="#CCCCCC" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Al <?=number_format($_pactas_comp_dist,3,'.',',')?> % de<br> actas computadas</div></td>
  </tr>
<tr bgcolor="#CCCCCC">
  <td height="30" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Regiones</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">%</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Provincias</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">%</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Distritos</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">%</div></td>
</tr>
<?php
$rs	=	consultar($conexion, $consulta);		
while($fila	=	extraer($rs)){
	if($fila["ROWNUM"]<=5){	
		$_otros_pre1 += $fila["PRESIDENTE"];
		$_otros_prov1 += $fila["PROVINCIAL"];
		$_otros_dist1 += $fila["DISTRITAL"];
?>
<tr>
  <td class="borde_celda" style="padding:6px" nowrap><div align="left"><span class="arial 16 negrita"><?=$fila["TDESC_AGRUPOL"]?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PRESIDENTE"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_PRE"],3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PROVINCIAL"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_PROV"],3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["DISTRITAL"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_DIST"],3,'.',',')?></span></div></td>
</tr>
<?php
	}else{
		$_otros_pre2 += $fila["PRESIDENTE"];
		$_otros_prov2 += $fila["PROVINCIAL"];
		$_otros_dist2 += $fila["DISTRITAL"];

		$_porc_pre2 += $fila["PORC_PRE"];
		$_porc_prov2 += $fila["PORC_PROV"];
		$_porc_dist2 += $fila["PORC_DIST"];
		
	}
}
?>
<tr>
  <td class="borde_celda" style="padding:6px" nowrap><span class="arial 16 negrita">Otros</span>&nbsp;&nbsp;</td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_pre2,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_porc_pre2,3,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_prov2,0,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_porc_prov2,3,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_dist2,0,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_porc_dist2,3,'.',',')?>
  </span></div></td>
</tr>
<tr bgcolor="#CCCCCC">
  <td class="borde_celda" style="padding:6px" nowrap><span class="arial 16 negrita">Totales:</span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_pre2+$_otros_pre1,0,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">100.000</span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_prov2+$_otros_prov1,0,'.',',')?>
  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">100.000</span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
    <?=number_format($_otros_dist2+$_otros_dist1,0,'.',',')?>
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