<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";								//DEFINIMOS EL RS
?>
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript">
function detalle(id){
	obj=document.getElementById(id);
	if(obj.style.display == 'none'){
		obj.style.display = 'inline';
	}else{
		obj.style.display = 'none';
	}
}
</script>
<script language="javascript" src="../../javascript/seguridad_header.js" type="text/javascript"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js" type="text/javascript"></script>
<div align="center">
  <?  $txt_titulo="PROBABLES REGIONES Y ORGANIZACIONES POLÍTICAS QUE VAN A SEGUNDA ELECCIÓN PARA PRESIDENTE Y VICEPRESIDENTE REGIONAL";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_pres.php");?>
</div>
<br>
<br>
<table align="center" class="borde_tabla" width="60%">
<tr bgcolor="#CCCCCC">
  <td height="30" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Región</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Actas<br>
    Contabilizadas</div></td>
    <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">% Actas<br>
    Contabilizadas</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Actas<br>
    Procesadas</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">% Actas<br>
    Procesadas</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Detalle</div></td>
</tr>
<? require("rep/rep_segunda_vuelta_con.php");?>
<?php
//echo $consulta1;
$rs	=	consultar($conexion, $consulta1);	
while($fila	=	extraer($rs)){
$_ubigeo = substr($fila["CCODI_REGION"],4,2).'0000';
$_region = $fila["CCODI_REGION"];
?>
<tr <? if($fila["PARTICIPA_2V"]){ ?>bgcolor="#FFFFCC" <? }?>>
  <td class="borde_celda" style="padding:6px" nowrap><span class="arial 16 negrita"><?=$fila["TDESC_REGION"]?></span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_ACTAS_COMPUTADAS"],0,'.','')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_ACTAS_COMPUTADAS"],3,'.','')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_ACTAS_PROCESADAS"],0,'.','')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_ACTAS_PROCESADAS"],3,'.','')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap align="center"><? //if($fila["PARTICIPA_2V"]){ ?><img src="../../imagenes/site/lupa.gif" border="0" onClick="javascript:detalle('<?=$_region?>')" style="cursor:hand" align="absmiddle"> <? //}?></td>
</tr>
<tr>
<td colspan="4">
<!------------------------------------>
<table id="<?=$_region?>" cellpadding="0" cellspacing="0" class="borde_tabla" align="center" style="display:none" >
<tr bgcolor="#CCCCCC">
  <td class="borde_celda"><div align="center" class="arial 14 negrita azul">Probables Organizaciones Pol&iacute;ticas para 2da vuelta</div></td>
  <td class="borde_celda"><div align="center" class="arial 14 negrita azul">Votos<br>Válidos</div></td>
  <td class="borde_celda"><div align="center" class="arial 14 negrita azul" style="width:60">% Votos<br>Válidos</div></td>
  </tr>
	<?php
	require("rep/rep_segunda_vuelta_con.php");
	//echo $consulta2; //exit();
	$rs2	=	consultar($conexion, $consulta2);		
	while($fila2	=	extraer($rs2)){
	?>
	<!---------------------------->
	<tr>
	  <td class="borde_celda" nowrap="nowrap"><div align="left"><span class="arial 14 negrita"><?=$fila2["TDESC_AGRUPOL"]?></span></div></td>
	  <td class="borde_celda" nowrap="nowrap"><div align="center"><span class="arial 14 negrita"><?=number_format($fila2["VOTOS"],0,'.',',')?></span></div></td>
	  <td nowrap="nowrap" class="borde_celda"><div align="center"><span class="arial 14 negrita"><?=number_format($fila2["PORC_VALIDOS"],3,'.',',')?></span></div></td>	  
	</tr>
	<!---------------------------->
	<?php 
	} 
	?>
</table>
<!------------------------------------>
</td>
</tr>
<?php 
} 
?>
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