<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";								//DEFINIMOS EL RS

$curl	=	'';
if(isset($_REQUEST["region"]) && $_REQUEST["region"]!=''){
	$curl.="&region=".$_REQUEST["region"];
}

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
<form name="formulario" target="_self" action="rep_agrupol_reg_cons.php" method="get">
<div align="center">
  <?  $txt_titulo="RESULTADOS CONSEJERO REGIONAL POR PROVINCIA";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_pres.php");?>
</div>
<div align="center">
  <iframe id="ifrmubigeo" src="../provincias_x_region.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe>
</div>
<!----------------------------------------------------------------------->
<?php
if( !empty($_REQUEST["region"]) ){
?>

<table align="center" class="borde_tabla" cellpadding="0" cellspacing="0">
<tr bgcolor="#CCCCCC">
  <td height="30" class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Provincia</div></td>
  <td colspan="2" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Total <br>de Votos</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">% Actas<br>Contabilizadas</div></td>
</tr>
<? 	$_codi_region = $_REQUEST["region"];
  	require("rep/rep_agrupol_reg_cons_con.php");
  	//echo $consulta1."<br>";
  ?>
<?php
$rs	=	consultar($conexion, $consulta1);	
while($fila	=	extraer($rs)){
	$_codi_ubigeo = substr($fila["CCODI_UBIGEO"],0,4);
	require("rep/rep_agrupol_reg_cons_con.php");
	 //echo $consulta2."<br>";
	$_desc_prov = $fila["T_DESC_PROV"];
		$rs2	=	consultar($conexion, $consulta2);
		$_nombre_agrupol	= "";
		$_tot_votos			= 0;
		$_porc_computadas 	= 0;
		$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
		while($fila2	=	extraer($rs2)){
			$_nombre_agrupol	= $fila2["TDESC_AGRUPOL"];
			$_tot_votos			= $fila2["NVOTOS"];
			$_porc_computadas 	= $fila2["PORC_COMPUTADAS"];
			$_tnomb_simbolo_agrupol	=	"../../imagenes/simbolos/".$fila2["SIMBOLO"].".jpg";
			if(!file_exists($_tnomb_simbolo_agrupol) )
			$_tnomb_simbolo_agrupol	=	"../../imagenes/site/empty.gif";
			//$_tnomb_simbolo_agrupol	=	"../../librerias/numero.php?_numero_img=".$fila2["NNUME_LISTA"];			
			/*$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila2["SIMBOLO"];			
			if(!file_exists($_tnomb_imagen_agrupol) )
			$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";*/
		}
?>
<tr>
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita"><?=$_desc_prov?></span></td>
  <td class="borde_celda" style="padding:6px" width="250"><span class="arial 16 negrita"><?=$_nombre_agrupol?></span></td>
  <td class="borde_celda" style="padding:6px" nowrap align="center"><img src="<?=$_tnomb_simbolo_agrupol?>" height="50" border="0" align="absmiddle"></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_votos,0,'',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_porc_computadas,3,'.','')?></span></div></td>
</tr>

<?php 
} 
?>
</table>
<p><br>
  <br>
  <span class="ubiactual"><b>*	&nbsp;&nbsp;Esta información esta sujeta a cambios hasta no completar el 100% del cómputo.</b>
  <br>
  </span><span class="ubiactual" style="display:none"><b>*	&nbsp;&nbsp;La ONPE sigue a la espera de las resoluciones pendientes de los JEE y del JNE para llegar al 100% en actas contabilizadas.</b>
  <br>
</span></p>
<!----------------------------------------------------------------------->
<?php
}
?>
<input type="hidden" name="region">
</form>

<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>