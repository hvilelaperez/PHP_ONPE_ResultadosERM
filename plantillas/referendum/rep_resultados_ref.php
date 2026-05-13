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

/*	echo "Ambi:".$_REQUEST["ambi"]."--";
	echo "Dpto:".$_REQUEST["dpto"]."--";
	echo "Prov:".$_REQUEST["prov"]."--";
	echo "Dist:".$_REQUEST["dist"]."--";
*/	
$curl	=	'';
$ambi="";
if(isset($_REQUEST["ambi"]) && $_REQUEST["ambi"]!=''){
	$curl.="&ambi=".$_REQUEST["ambi"];
	switch($_REQUEST["ambi"]){
		case "T": $_filtro1=""; $ambi=""; break;//TODOS LOS AMBITOS
		default : $_filtro1=$_REQUEST["ambi"]; $ambi=$_REQUEST["ambi"]; break;//SOLO EL SELECCIONADO
	}
}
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
<form name="formulario" target="_self" action="../referendum/rep_resultados_ref.php" method="get">
<div align="center">
  <? $txt_titulo="RESULTADOS GENERALES REFERÉNDUM";?>
  <? include ("../referendum/encabezado_reporte.php");?>
  <? 
  //echo $curl."---".$ambi."<br>".$_filtro1."<br>";
  include ("../referendum/encabezado_avance.php");
   //echo $consulta; ?>
  <? require("../referendum/rep/rep_resultados_ref_con.php");?>
</div>
<div align="center"><iframe id="ifrmubigeo" src="../ubigeo_ref.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe></div>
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
if( !empty($_REQUEST["ambi"]) ){
?>
<strong><div align="center"><span class="arial_contenido_negrita"><strong>Consulta</strong></div>
	<div align="center"><span class="arial_contenido_negrita">¿Aprueba el "Proyecto de Ley<br>Devolución de dinero del FONAVI<br>a los Trabajadores que<br>contribuyeron al mismo"?</span></div>
	<br></strong>
<!--<table align="center" class="borde_tabla" width="70%">
<tr bgcolor="#CCCCCC">
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Consulta</div></td>
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Votos SI</div></td>
  <td nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Votos NO</div></td>
  <td nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Votos<br>Blancos</div></td>
  <td width="16%" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Votos<br>Nulos</div></td>
  <td width="17%" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Votos<br>Impugnados</div></td>
  <td nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Total de<br>Votos</div></td>
</tr>-->
<?php
$rsxx	=	consultar($conexion, $consulta3);	
$filaxx=extraer($rsxx);

$rs	=	consultar($conexion, $consulta1);	
//echo $consulta1;
$fila=extraer($rs);
//CALCULAMOS LA VOTACION DE VOTOS SI, NO, BLANCOS, NULOS E IMPUGNADOS		
$votos_si	=	$fila["NVOTOS_SI"];
$votos_no	=	$fila["NVOTOS_NO"];
$votos_bl	=	$fila["NVOTOS_BL"];
$votos_nl	=	$fila["NVOTOS_NL"];	
$votos_im	=	$fila["NVOTOS_IM"];	
$total_votos =  $votos_si + $votos_no + $votos_bl + $votos_nl + $votos_im;


$mitad_mas_uno_vv = ($votos_si + $votos_no)/2+1;
$treinta_por_ciento_tv = $total_votos*0.30;


if(($votos_si+$votos_no)==0){
	$totalx = 1;	
	
}else{
	$totalx = $votos_si+$votos_no;
	
}

?>

<table align="center" class="borde_tabla" width="400" >


<tr bgcolor="#CCCCCC" >
  <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Opciones</div></td>
  <td class="borde_celda" nowrap ><div align="center" class="arial 16 negrita azul">Votos</div>  </td>
 <td class="borde_celda" nowrap ><div align="center" class="arial 16 negrita azul">% de Votos Válidos</div>  </td>

</tr>
<tr height="30">
  <td class="borde_celda" nowrap><div align="left" class="arial 16 negrita azul">Votos SI</div></td>   
   <td class="borde_celda"><div align="right"><span class="arial 16 negrita"><?=number_format($votos_si,0,'.',',')?></span></div></td>
     <td class="borde_celda"><div align="right"><span class="arial 16 negrita"><?=number_format(100*($votos_si/$totalx),3,'.',',')?></span></div></td>
  
</tr>



<tr height="30">
  <td class="borde_celda" nowrap><div align="left" class="arial 16 negrita azul">Votos No</div></td>
  
  
  <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($votos_no,0,'.',',')?>
  </span></div>
   
  
  </td>
    <td class="borde_celda" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*($votos_no/$totalx),3,'.',',')?>
  </span></div>
   
  
  </td>

</tr>
<tr bgcolor="#CCCCCC" >
  <td class="borde_celda" width ="300" nowrap><div align="left" class="arial 16 negrita azul">Total de Votos Válidos</div></td>    <td class="borde_celda" >
  <div align="right"><span class="arial 16 negrita"><?=number_format($votos_no+$votos_si,0,'.',',')?>
  </span></div>  
    </td>
      <td class="borde_celda" >
  <div align="right"><span class="arial 16 negrita">100%
  </span></div>  
    </td>
    <td></td>
  </tr>
  
  <tr height="30">  <td class="borde_celda" nowrap><div align="left" class="arial 16 negrita azul">Votos Blancos </div> </td>  <td class="borde_celda"><div align="right"><span class="arial 16 negrita">
    <?=number_format($votos_bl,0,'.',',')?>
  </span></div></td>    </tr>
  
  
  <tr height="30">  <td class="borde_celda" nowrap><div align="left" class="arial 16 negrita azul">Votos Nulos </div></td>  <td width="16%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita">
	  <?=number_format($votos_nl,0,'.',',')?></span></div></td>
</tr>
 <tr height="30">  <td class="borde_celda" nowrap><div align="left" class="arial 16 negrita azul">Votos Impugnados</div> </td>
   <td width="17%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita">
	  <?=number_format($votos_im,0,'.',',')?></span></div></td>
 
</tr> 
<tr  bgcolor="#CCCCCC">  <td class="borde_celda" nowrap><div align="left" class="arial 16 negrita azul">Total de Votos Emitidos</div> </td> 
  <td width="40%" nowrap="nowrap" class="borde_celda" ><div align="right"><span class="arial 16 negrita">
	  <?=number_format($total_votos,0,'.',',')?></span></div></td>
 </tr>

</table>



<!--<tr>
  <td width="17%" nowrap class="borde_celda"><div align="center"><span class="arial_contenido_negrita">¿Aprueba el "Proyecto de Ley<br>Devolución de dinero del FONAVI<br>a los Trabajadores que<br>contribuyeron al mismo"?</span></div></td>
<td width="17%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita">
  			<?=number_format($votos_si,0,'.',',')?></span></div></td>
  <td width="17%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita"><?=number_format($votos_no,0,'.',',')?>
  </span></div></td>
  <td width="16%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita">
    <?=number_format($votos_bl,0,'.',',')?>
  </span></div></td>
  <td width="16%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita">
	  <?=number_format($votos_nl,0,'.',',')?></span></div></td>
  <td width="17%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita">
	  <?=number_format($votos_im,0,'.',',')?></span></div></td>
  <td width="17%" nowrap class="borde_celda"><div align="right"><span class="arial 16 negrita">
	  <?=number_format($total_votos,0,'.',',')?></span></div></td>
</tr>

</table>-->
<?php
$rs	=	consultar($conexion, $consulta2);
//echo $consulta2;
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
	
	if($_REQUEST["ambi"]=='E' || $_REQUEST["ambi"]=='' || $_REQUEST["ambi"]=='T'){
		$_mesas_fusionadas = $filaxx['MESA_FUSIONADA'];
	}
	
	$_mesas_habiles			=	$fila["TOT_MESAS_HABIL"];
	
	$_electores_habiles_ac_compu	=	$fila["NELEC_HABIL_COMPU"];	
	$_porc_procesadas		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_porc_por_procesar		=	100 - number_format($fila["PORC_ACTAS_PROCESADAS"],3,'.',',');
	//FIN DATOS DE LA GLOSA INFERIOR
}
?>
<table width="90%" align="center">
<tr valign="middle">
  <td><span class="arial_contenido_negrita">Total de Electores Hábiles de las actas contabilizadas: </span><span class="arial_contenido">
    <?=number_format($_electores_habiles_ac_compu,0,'.',',')?>
  </span></td>
  <td>&nbsp;</td></tr>
</table>


<br>
<? if($ambi==""){?>
<table width="90%" align="center">
<tr valign="middle">
  <td><span class="arial 12 negrita azul">ART 42.  EFECTO DE LA CONSULTA.  LEY DE LOS DERECHOS DE PARTICIPACIÓN Y CONTROL CIUDADANOS LEY N. 26300</span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido_negrita">Condición 1. mitad más uno de los votantes, sin tener en cuenta los votos nulos o en blanco  </span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido_negrita">Condición 2. por no menos del 30% del número total de votantes
    <?=number_format($treinta_por_ciento_tv,0,'.',',')?>
  </span></td>
  </tr>
</table>

<? }?>

<br>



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
        <td class="arial_contenido"><div align="right"><?php if($_REQUEST["ambi"]=='E' || $_REQUEST["ambi"]=='' || $_REQUEST["ambi"]=='T'){ ?><?php echo number_format($_mesas_fusionadas+$_mesas_por_informar+$_mesas_no_insta+$_mesas_insta,0,'.',',');   }else{ ?><?=number_format($_mesas_habiles,0,'.',',')?> <?php } ?></div></td>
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
<br>
<!-- 
<? //if($ambi==""){?>
<table width="90%" align="center">
<tr valign="middle">
  <td><span class="arial 12 negrita azul">ART 42.  EFECTO DE LA CONSULTA.  LEY DE LOS DERECHOS DE PARTICIPACIÓN Y CONTROL CIUDADANOS LEY N. 26300</span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido_negrita">Condición 1. mitad más uno de los votantes, sin tener en cuenta los votos nulos o en blanco
  <?//=number_format($mitad_mas_uno_vv,0,'.',',')?> 
  <?php 
	//$p_votos_si =  $votos_si / ($votos_si + $votos_no);
  ?>
  (<?//=number_format($p_votos_si ,3,'.',',')*100?>%) </span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido_negrita">Condición 2. por no menos del 30% del número total de votantes
    <?//=number_format($treinta_por_ciento_tv,0,'.',',')?>
  </span></td>
  </tr>
</table>
<? //}?>
-->
<?php
}
?>
<input type="hidden" name="ambi">
<input type="hidden" name="dpto">
<input type="hidden" name="prov">
<input type="hidden" name="dist">
</form>
<br><br>
<?php cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>