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
//echo $_filtro1;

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
<form name="formulario" target="_self" action="rep_resultados_prov_mun.php" method="get">
<div align="center">
  <? $txt_titulo="RESULTADOS MUNICIPAL PROVINCIAL";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_prov.php");?>
  <? require("rep/rep_resultados_prov_mun_con.php");?>
</div>
<div align="center"><iframe id="ifrmubigeo" src="../ubigeo_prov_mun.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe></div>
<table>
<tr><td>
<table align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td class="arial_contenido"><span style="color:#CC0000;font-size:18px">*</span>&nbsp;&nbsp;&nbsp;&nbsp;Actas Procesadas: Todas aquellas actas que ingresaron al C.C. y pasaron por la digitaci&oacute;n y verificaci&oacute;n. </td>
  </tr>
  <tr>
    <td class="arial_contenido"><span style="color:#CC0000;font-size:18px">**</span> &nbsp;&nbsp;Actas Contabilizadas: Todas aquellas actas cuyos votos han sido contabilizados. </td>
  </tr>
</table>
</td></tr>
</table>
<br>
<!----------------------------------------------------------------------->
<?php
if( !empty($_REQUEST["dpto"]) && !empty($_REQUEST["prov"])  ){
?>
<table align="center" class="borde_tabla" width="90%">
<tr bgcolor="#CCCCCC">
  <td colspan="3" class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Votos</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">%Votos<br>
  V&aacute;lidos</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">%Votos<br>Emitidos</div></td>
</tr>
<?php
//echo $consulta1;
$rs	=	consultar($conexion, $consulta1);		
while($fila	=	extraer($rs)){
	if($fila["CCODI_AGRUPOL"]!='80' && $fila["CCODI_AGRUPOL"]!='81' && $fila["CCODI_AGRUPOL"]!='82' ){
	//IMAGEN DE LAS AGRUPACIONES	
		$_tnomb_simbolo_agrupol	=	"../../imagenes/simbolos/".$fila["SIMBOLO"].".jpg";
		if(!file_exists($_tnomb_simbolo_agrupol) )
			$_tnomb_simbolo_agrupol = "../../librerias/numero.php?_numero_img=".$fila["NNUME_LISTA"];	
			//$_tnomb_simbolo_agrupol	=	"../../imagenes/site/empty.gif";				
			
		/*if(substr($fila["SIMBOLO"],strlen($fila["SIMBOLO"])-3)=='gif'){		
			$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila["SIMBOLO"];
			if(!file_exists($_tnomb_imagen_agrupol) )
				$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
		}else{
			$_tnomb_imagen_agrupol = "../../librerias/numero.onpe?_numero_img=".$fila["SIMBOLO"];			
		}		*/	
			$_sum_porc_val = $_sum_porc_val + $fila["PORC_VALIDOS"];
			$_sum_porc_emi = $_sum_porc_emi + $fila["PORC_EMITIDOS"];
?>
<tr>
  <td class="borde_celda" style="border-right-style:none" width="270"><span class="arial 16 negrita" nowrap><?=$fila["TDESC_AGRUPOL"]?></span></td>
  <td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap><div align="right"><img src="<?=$_tnomb_simbolo_agrupol?>" height="50" width="50" border="0" align="absmiddle"></div></td>
  <td class="borde_celda" style="border-left-style:none; border-right-style:none; padding:2px" nowrap></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["NVOTOS"],0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_VALIDOS"],3,'.',',')?> % </span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["PORC_EMITIDOS"],3,'.',',')?> % </span></div></td>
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
<tr bgcolor="#cccccc">
  <td colspan="3" bgcolor="#cccccc" class="borde_celda" nowrap height="30"><span class="arial 16 negrita azul">Total de Votos V&aacute;lidos</span></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita azul"><?=number_format($_tot_votos_validos,0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita azul"> <?=number_format((($_sum_porc_val>0)?100:0),3,'.',',')?> % </span></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita azul"> <?=number_format(100*$_tot_votos_validos/(($_tot_votos_emit==0)?1:$_tot_votos_emit),3,'.',',')?> % </span></div></td>
</tr>
<tr>
  <td colspan="3" class="borde_celda" nowrap height="30"><span class="arial 16 negrita">Votos Blancos</span></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_votos_blancos,0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap>&nbsp;</td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"> <?=number_format($_tot_votos_blancos_porc,3,'.',',')?> % </span></div></td>
</tr>
<tr>
  <td colspan="3" class="borde_celda" nowrap height="30"><span class="arial 16 negrita">Votos Nulos</span></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_votos_nulos,0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap>&nbsp;</td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"> <?=number_format($_tot_votos_nulos_porc,3,'.',',')?> % </span></div></td>
</tr>
<tr>
  <td colspan="3" class="borde_celda" nowrap height="30"><span class="arial 16 negrita">Votos Impugnados (Pendientes para resolución)</span></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_votos_impug,0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap>&nbsp;</td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"> <?=number_format($_tot_votos_impug_porc,3,'.',',')?> % </span></div></td>
</tr>
<tr bgcolor="#cccccc">
  <td colspan="3" bgcolor="#cccccc" class="borde_celda" nowrap height="35"><span class="arial 16 negrita azul">Total de Votos Emitidos </span></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita azul"><?=number_format($_tot_votos_emit,0,'.',',')?></span></div></td>
  <td class="borde_celda" nowrap><div align="right"></div></td>
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita azul"> <?=number_format((($_sum_porc_emi>0)?100:0),3,'.',',')?> % </span></div></td>
</tr>
</table>
<table width="90%" align="center">
<tr valign="middle">
  <td><span class="arial_contenido_negrita">Total de Electores Hábiles de las actas contabilizadas: </span><span class="arial_contenido">
    <?=number_format($_electores_habiles_ac_compu,0,'.',',')?>
  </span></td>
  <td>&nbsp;</td></tr>
</table>
<table border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="383" rowspan="2" class="borde_celda" style="border-right-style:none ">
	<table>
        <tr>
          <td width="17"></td>
          <td width="300"></td>
          <td width="33"></td>
        </tr>
        <tr>
          <td class="arial_titulo" colspan="2">Actas procesadas <span style="color:#CC0000">*</span> (<?=number_format($_porc_procesadas,3,'.',',')?>%) </td>
          <td class="arial_titulo"><div align="right"><?=number_format($_actas_procesadas,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td class="normal12"><span class="arial_contenido">Contabilizadas Normales </span><span class="arial_titulo">(A)</span></td>
          <td class="arial_contenido"><div align="right"><?=number_format($_actas_contab_normales,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
		  <td></td>
          <td class="arial_titulo">Actas Observadas </td>
          <td class="arial_titulo" align="right"><?=number_format($_actas_contab_impug+$_actas_error_material+$_actas_solicitud_nul+$_actas_otras_obs,0,'.',',')?></td>
        </tr>
        <tr>
          <td></td>
		  
          <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Con Votos impugnados <span class="arial_titulo">(B)</span></td>
          <td class="arial_contenido"><div align="right"><?=number_format($_actas_contab_impug,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Con Error Material </td>
          <td class="arial_contenido"><div align="right"><?=number_format($_actas_error_material,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Con Solicitud de nulidad </td>
          <td class="arial_contenido"><div align="right"><?=number_format($_actas_solicitud_nul,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Con Ilegibilidad u otras Observaciones </td>
          <td class="arial_contenido"><div align="right"><?=number_format($_actas_otras_obs,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
		  <td class="arial_titulo">Anuladas por Resoluci&oacute;n </td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Contabilizadas Anuladas <span class="arial_titulo">(F)</span></td>
          <td class="arial_contenido"><div align="right"><?=number_format($_actas_conta_anuladas,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td class="arial_contenido" nowrap>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Actas de Mesas No instaladas <span class="arial_titulo">(G)</span></td>
          <td class="arial_contenido"><div align="right"><?=number_format($_actas_mesa_no_insta,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td colspan="2" class="arial_titulo">Actas por procesar (<?=number_format($_porc_por_procesar,3,'.',',')?> %) </td>
          <td class="arial_titulo"><div align="right"><?=number_format($_mesas_por_informar+$_mesas_no_insta+$_mesas_insta-$_actas_procesadas,0,'.',',')?></div></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
        </tr>
    </table></td>
    <td class="borde_celda" valign="top" style="border-bottom-style:none"><table>
      <tr>
        <td width="172"></td>
        <td width="34"></td>
      </tr>
      <tr>
        <td class="arial_titulo">Mesas </td>
        <td class="arial_titulo"><div align="right"><?=number_format(($_mesas_por_informar+$_mesas_no_insta+$_mesas_insta),0,'.',',')?></div></td>
      </tr>
      <tr>
        <td class="arial_contenido" nowrap>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Avance de Mesas Instaladas <span class="arial_titulo">(H)</span></td>
        <td class="arial_contenido"><div align="right"><?=number_format($_mesas_insta,0,'.',',')?></div></td>
      </tr>
      <tr>
        <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mesas No Instaladas <span class="arial_titulo">(I)</span></td>
        <td class="arial_contenido"><div align="right"><?=number_format($_mesas_no_insta,0,'.',',')?></div></td>
      </tr>
      <tr>
        <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mesas Por Informar <span class="arial_titulo">(J)</span></td>
        <td class="arial_contenido"><div align="right"><?=number_format($_mesas_por_informar,0,'.',',')?></div></td>
      </tr>
      <tr>
        <td class="arial_titulo" nowrap>Informaci&oacute;n Referencial </td>
        <td></td>
      </tr>
      <tr>
        <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Mesas Agrupadas </td>
        <td class="arial_contenido"><div align="right"><?=number_format($_mesas_fusionadas,0,'.',',')?></div></td>
      </tr>
      <tr>
        <td class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Grupo de Votación </td>
        <td class="arial_contenido"><div align="right"><?=number_format($_mesas_habiles,0,'.',',')?></div></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td class="borde_celda" valign="top" width="225">
	<table>
        <tr>
          <td rowspan="2" class="arial_contenido">% de Actas Contabilizadas <span style="color:#CC0000;font-size:18px">**</span></td>
          <td rowspan="2" class="arial_contenido" nowrap><div align="center">=</div></td>
          <td valign="bottom" class="arial_contenido" style="border-bottom-style:solid; border-bottom-width:1px; border-bottom-color:#000000" nowrap><div align="center" class="arial_contenido_negrita">A+B+F+G </div></td>
        </tr>
        <tr>
		  <td class="arial_contenido" valign="top" nowrap><div align="center" class="arial_contenido_negrita">H+I+J </div></td>
        </tr>
		</table>
</td>
  </tr>
</table>
<!----------------------------------------------------------------------->
<?php
}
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