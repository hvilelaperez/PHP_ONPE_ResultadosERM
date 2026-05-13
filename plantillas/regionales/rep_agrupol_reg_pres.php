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
<script language="javascript" src="../../javascript/seguridad_header.js" type="text/javascript"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js" type="text/javascript"></script>
<div align="center">
  <?  $txt_titulo="RESULTADOS PRESIDENTE Y VICEPRESIDENTE POR REGIÓN";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_pres.php");?>
</div>
<br>
<br>
<table align="center" class="borde_tabla" cellpadding="0" cellspacing="0">
<tr bgcolor="#CCCCCC">
  <td height="30" class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Región </div></td>
  <td colspan="2" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Total <br>de Votos</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">% Actas<br>Contabilizadas</div></td>
</tr>
<? require("rep/rep_agrupol_reg_pres_con.php");?>
<?php
//echo $consulta1."<br>";
$rs	=	consultar($conexion, $consulta1);		
while($fila	=	extraer($rs)){
	$_codi_region = $fila["CCODI_REGION"];
	require("rep/rep_agrupol_reg_pres_con.php");
	$_desc_region = $fila["TDESC_REGION"];
	    //echo $_codi_region."---".$_desc_region."-----".$consulta2."<br><br>";
		$rs2	=	consultar($conexion, $consulta2);
		$_nombre_agrupol	= "";
		$_tot_votos			= 0;
		$_porc_computadas 	= 0;
		$_tnomb_simbolo_agrupol	=	"../../imagenes/site/empty.gif";
		$_tnomb_foto_agrupol	=	"../../imagenes/site/empty.gif";
		while($fila2	=	extraer($rs2)){
			$_nombre_agrupol	= $fila2["TDESC_AGRUPOL"];
			$_tot_votos			= $fila2["NVOTOS"];
			$_porc_computadas 	= $fila2["PORC_COMPUTADAS"];
			$_tnomb_simbolo_agrupol	=	"../../imagenes/simbolos/".$fila2["SIMBOLO"].".jpg";
			//$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila2["SIMBOLO"];
			$_tnomb_foto_agrupol	=	"../../imagenes/fotos/".$fila2["FOTO"].".jpg";
			if(!file_exists($_tnomb_simbolo_agrupol) )
			$_tnomb_simbolo_agrupol	=	"../../imagenes/site/empty.gif";
			//$_tnomb_simbolo_agrupol	=	"../../librerias/numero.php?_numero_img=".$fila2["NNUME_LISTA"];
			if(!file_exists($_tnomb_foto_agrupol) )
			$_tnomb_foto_agrupol	=	"../../imagenes/site/empty.gif";
		}		
?>
<tr>
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita"><?=$fila["TDESC_REGION"]?></span></td>
  <td class="borde_celda" style="padding:6px" width="250"><span class="arial 16 negrita"><?=$_nombre_agrupol?></span></td>
  <td class="borde_celda" style="padding:6px" nowrap align="center"><img src="<?=$_tnomb_simbolo_agrupol?>" height="50" border="0" align="absmiddle">&nbsp;<img src="<?=$_tnomb_foto_agrupol?>" height="50" border="0" align="absmiddle"></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_votos,0,'',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_porc_computadas,3,'.','')?></span></div></td>
</tr>

<?php 
} 
?>
</table>
<br>
<br>
<span class="ubiactual"><b>*	&nbsp;&nbsp;Esta información esta sujeta a cambios hasta no completar el 100% del cómputo.</b>
<br>
</span><span class="ubiactual" style="display:none"><b>*	&nbsp;&nbsp;La ONPE sigue a la espera de las resoluciones pendientes de los JEE y del JNE para llegar al 100% en actas contabilizadas.</b>
<br>
</span>
<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>