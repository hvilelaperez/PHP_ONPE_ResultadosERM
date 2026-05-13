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


if(!empty($_REQUEST["prov"]) && $_REQUEST["prov"]!='T')
	$_filtro1 = substr($_REQUEST["prov"],0,4);
if(!empty($_REQUEST["dist"]) && $_REQUEST["dist"]!='T')
	$_filtro1 = $_REQUEST["dist"];
	echo $_filtro1;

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
<form name="formulario" target="_self" action="rep_alcaldias_mun.php" method="get">
<div align="center">
  <? $txt_titulo="ALCALDÍAS PROVINCIALES Y DISTRITALES POR ORGANIZACIÓN POLÍTICA";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_prov.php");?>
  <? require("rep/rep_resultados_prov_mun_con.php");?>
</div>

<p>
  <!----------------------------------------------------------------------->
  <?php
//if( !empty($_REQUEST["dpto"]) && !empty($_REQUEST["prov"])  ){
?>
</p>
<div align="center"><iframe id="ifrmubigeo" src="../ubigeo_prov_mun.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe></div>
<table align="center" class="borde_tabla" width="60%">
  <tr bgcolor="#CCCCCC">
  <td colspan="3" class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Alcaldias <br>Provinciales</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Alcaldias<br> Distritales</div></td>  
</tr>
<?php
$rs	=	consultar($conexion, $consulta1);		
while($fila	=	extraer($rs)){
	if($fila["CCODI_AGRUPOL"]!='80' && $fila["CCODI_AGRUPOL"]!='81' && $fila["CCODI_AGRUPOL"]!='82' ){
	//IMAGEN DE LAS AGRUPACIONES
		if(substr($fila["SIMBOLO"],strlen($fila["SIMBOLO"])-3)=='gif'){		
			$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila["SIMBOLO"];
			if(!file_exists($_tnomb_imagen_agrupol) )
				$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
		}else{
			$_tnomb_imagen_agrupol = "../../librerias/numero.onpe?_numero_img=".$fila["SIMBOLO"];			
		}			
			$_sum_porc_val = $_sum_porc_val + $fila["PORC_VALIDOS"];
			$_sum_porc_emi = $_sum_porc_emi + $fila["PORC_EMITIDOS"];
?>
<tr>
  <td class="borde_celda" style="border-right-style:none" width="270"><span class="arial 16 negrita" nowrap><?=$fila["TDESC_AGRUPOL"]?></span></td>
  <td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap><div align="center"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" width="50" border="0" align="absmiddle"></div></td>
  <td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["NVOTOS"],0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(203060401025,0,'.','')?></span></div></td>  
</tr>
<?php 
	}else{
	//CALCULAMOS LA VOTACION DE VOTOS BLANCOS, NULOS E IMPUGNADOS
	$_tot_votos_validos		=	$fila["TOT_VALIDOS"];//0
	$_tot_votos_emit		=	$fila["TOT_EMITIDOS"];//
		//VOTOS BLANCOS
		if($fila["CCODI_AGRUPOL"]=='80'){
			$_tot_votos_blancos		=$fila["NVOTOS"];
			$_tot_votos_blancos_porc=$fila["PORC_EMITIDOS"];
		}
		//FIN VOTOS BLANCOS
		//VOTOS NULOS
		if($fila["CCODI_AGRUPOL"]=='81'){
			$_tot_votos_nulos		=$fila["NVOTOS"];
			$_tot_votos_nulos_porc	=$fila["PORC_EMITIDOS"];
		}
		//FIN VOTOS NULOS
		//VOTOS IMPUGNADOS
		if($fila["CCODI_AGRUPOL"]=='82'){
			$_tot_votos_impug		=$fila["NVOTOS"];
			$_tot_votos_impug_porc	=$fila["PORC_EMITIDOS"];
		}
		//FIN VOTOS IMPUGNADOS
	//FIN CALCULAMOS
	$_sum_porc_emi = $_sum_porc_emi + $fila["PORC_EMITIDOS"];
	}
	//FIN REGISTRO DE CANDIDATOS
} 

$rs	=	consultar($conexion, $consulta2);		
while($fila	=	extraer($rs)){
	//DATOS DE LA GLOSA INFERIOR
	$_actas_procesadas		=	$fila["TOT_ACTAS_PROCESADAS"];
	$_actas_contab_normales	=	$fila["TOT_ACTAS_NORMALES"];
	$_actas_contab_impug	=	$fila["TOT_ACTAS_VOTOS_IMPUGNADOS"];
	$_actas_error_material	=	$fila["TOT_ACTAS_ERROR_MAT"];
	$_actas_solicitud_nul	=	$fila["TOT_ACTAS_SOL_NULIDAD"];
	$_actas_otras_obs		=	$fila["TOT_ACTAS_ILE_OTRAS_OBS"];
	$_actas_conta_anuladas	=	$fila["TOT_ACTAS_CONTA_ANULADAS"];
	$_actas_mesa_no_insta	=	$fila["TOT_ACTAS_MESA_NO_INSTALADAS"];
	$_mesas_insta			=	$fila["TOT_MESA_INSTALADA"];
	$_mesas_no_insta		=	$fila["TOT_MESA_NO_INSTALADA"];
	$_mesas_por_informar	=	$fila["TOT_MESA_POR_INFORMAR"];
	$_mesas					=	$fila["A_INSTALAR"];
	$_mesas_fusionadas		=	$fila["TOT_MESA_FUSIONADA"];
	$_mesas_habiles			=	$fila["TOT_MESAS_HABIL"];
	$_electores_habiles_ac_compu	=	$fila["NELEC_HABIL_COMPU"];
	
	$_porc_procesadas		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_porc_por_procesar		=	100 - number_format($fila["PORC_ACTAS_PROCESADAS"],3,'.',',');
	//FIN DATOS DE LA GLOSA INFERIOR
}
?>
</table>
<br>
<br>
<span class="ubiactual"><b>*	&nbsp;&nbsp;Esta información esta sujeta a cambios hasta no completar el 100% del cómputo.</b>
<br>
</span>
<!----------------------------------------------------------------------->
<?php
//}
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