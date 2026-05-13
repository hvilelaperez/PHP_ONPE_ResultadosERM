<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
// este reporte deberia aparecer cuando se complete el 100 % de las actas contabilizadas
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<?php
$curl	=	'';
if(isset($_REQUEST["region"]) && $_REQUEST["region"]!=''){
	$curl.="&region=".$_REQUEST["region"];
}
if(isset($_REQUEST["prov"]) && $_REQUEST["prov"]!=''){
	$curl.="&prov=".$_REQUEST["prov"];
}
if(isset($_REQUEST["dist"]) && $_REQUEST["dist"]!=''){
	$curl.="&dist=".$_REQUEST["dist"];
}


if(!empty($_REQUEST["prov"]) && $_REQUEST["prov"]!='T')
	$_filtro1 = substr($_REQUEST["prov"],0,4);
if(!empty($_REQUEST["dist"]) && $_REQUEST["dist"]!='T')
	$_filtro1 = $_REQUEST["dist"];

$_filtro2 = $_REQUEST["region"];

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

<form name="formulario" target="_self" action="rep_resultados_alaldias_reg_cons.php" method="get">
<div align="center">
  <?  $txt_titulo="NUMERO DE AUTORIDADES REGIONALES SEGUN ORGANIZACIONES POLITICAS ";?>
  <? include ("encabezado_reporte_alcaldia.php");?>
  <? include ("encabezado_avance_alcaldia.php");?>
  <? require("rep/rep_alcaldias_reg_con.php");
    //echo $consulta1."<br>".$consulta2;
  ?>
<!--</div>
<div align="center"><iframe id="ifrmubigeo" src="../ubigeo_cons.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe></div>-->
<table>
<tr><td>

</td></tr>
</table>
<br>
<!----------------------------------------------------------------------->
<?php

?>

<table align="center" class="borde_tabla" width="80%">
<tr bgcolor="#CCCCCC">
  <td colspan="2" class="borde_celda"  ><div align="center" class="arial 16 negrita azul">Organizaciones Pol&iacute;ticas</div>
  </td>
  <td class="borde_celda" ><div align="center" class="arial 16 negrita azul">Autoridades<BR> Regionales</div></td>
  <td class="borde_celda" ><div align="center" class="arial 16 negrita azul">Consejeros <br>Regionales</div></td>
  </tr>
<?php

$rs	=	consultar($conexion, $consulta1);		
while($fila	=	extraer($rs)){
	if($fila["CCODI_AGRUPOL"]!='80' && $fila["CCODI_AGRUPOL"]!='81' && $fila["CCODI_AGRUPOL"]!='82' ){
	//IMAGEN DE LAS AGRUPACIONES
		$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila["SIMBOLO"];
		if(!file_exists($_tnomb_imagen_agrupol) )
			$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
	?>
<tr>
  <td class="borde_celda" style="border-right-style:none" width="270"><span class="arial 16 negrita" nowrap><?=$fila["TDESC_AGRUPOL"]?></span></td>
  <td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap><div align="center"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" border="0" align="absmiddle"></div></td>
 
  <!--<td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap><?//=number_format($fila["NUM"],0,'.',',')?></td>-->
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["NUM"],0,'.',',')?></span></div></td>
    <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["NUM"],0,'.',',')?></span></div></td>
   </tr>
<?php 
	}
}

?>
</table>

<!----------------------------------------------------------------------->
<?php
?>
<input type="hidden" name="region">
<input type="hidden" name="prov">
<input type="hidden" name="dist">
</form>
<br><br>
<?php cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>