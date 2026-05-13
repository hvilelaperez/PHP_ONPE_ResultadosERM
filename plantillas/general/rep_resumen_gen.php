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

  <?  $txt_titulo="RESUMEN GENERAL ";?>
  <? include ("encabezado_reporte.php");?>
  <? //include ("encabezado_avance.php");?>
</div>
<br>
<?php 
require("rep/rep_resumen_gen_con.php");
$rs	=	consultar($conexion, $consulta1);	

if($fila	=	extraer($rs)){

	$_tmesas_asig_reg		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_proc_reg		=	$fila["TOT_ACTAS_PROCESADAS"];
	$_pactas_proc_reg		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_tactas_com_reg		=	$fila["TOT_ACTAS_COMPUTADAS"];
	$_pactas_com_reg		=	$fila["PORC_ACTAS_COMPUTADAS"];
}

$rs2	=	consultar($conexion, $consulta2);		
if($fila	=	extraer($rs2)){

	$_tmesas_asig_cons		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_proc_cons		=	$fila["TOT_ACTAS_PROCESADAS"];
	$_pactas_proc_cons		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_tactas_com_cons		=	$fila["TOT_ACTAS_COMPUTADAS"];
	$_pactas_com_cons		=	$fila["PORC_ACTAS_COMPUTADAS"];
}
$rs3	=	consultar($conexion, $consulta3);		
if($fila	=	extraer($rs3)){

	$_tmesas_asig_prov		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_proc_prov		=	$fila["TOT_ACTAS_PROCESADAS"];
	$_pactas_proc_prov		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_tactas_com_prov		=	$fila["TOT_ACTAS_COMPUTADAS"];
	$_pactas_com_prov		=	$fila["PORC_ACTAS_COMPUTADAS"];
}
$rs4	=	consultar($conexion, $consulta4);		
if($fila	=	extraer($rs4)){

	$_tmesas_asig_dist		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_proc_dist		=	$fila["TOT_ACTAS_PROCESADAS"];
	$_pactas_proc_dist		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_tactas_com_dist		=	$fila["TOT_ACTAS_COMPUTADAS"];
	$_pactas_com_dist		=	$fila["PORC_ACTAS_COMPUTADAS"];
}
$rs5	=	consultar($conexion, $consulta5);		
if($fila	=	extraer($rs5)){

	$_tmesas_asig_ref		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_proc_ref		=	$fila["TOT_ACTAS_PROCESADAS"];
	$_pactas_proc_ref		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_tactas_com_ref		=	$fila["TOT_ACTAS_COMPUTADAS"];
	$_pactas_com_ref		=	$fila["PORC_ACTAS_COMPUTADAS"];
}
?>

<!--<table width="95%" align="center">
<tr valign="middle">
  <td><span class="arial_contenido_negrita">Total de Electores H&aacute;biles de las actas contabilizadas: </span><span class="arial_contenido"><?//=number_format($_telec_habil_reg,0,'.',',')?></span></td>
  <td><div align="right"><a href="rep_resultados_reg_pres.php" class="ubigeo" <?//=barra_estado()?> ><span class="arial_contenido_negrita">Lista completa de resultados</span> <img src="../../imagenes/site/lupa.gif" border="0"><span class="ubiactual">*</span></a></div></td></tr>
</table>
<br>-->
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
<tr>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" colspan="5"><span class="arial 15 azul negrita">Presidente y Vicepresidente Regional</span></td>            
		</tr>
        <tr> 
                <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Total de Actas</span></td>       
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Contabilizadas</span></td>
         <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Procesadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Contabilizadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Procesadas</span></td>

        </tr>       
		       
		<tr>
        <td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tmesas_asig_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_com_reg,0,'.',',')?></span></td>	
<td class="borde_celda" align="right" ><span class="arial 15 negrita"><?=number_format($_tactas_proc_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_pactas_com_reg,3,'.',',')?></span></td>

<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_pactas_proc_reg,3,'.',',')?></span></td>

        </tr>
</table>
<br><br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
  <tr>
  
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" colspan="5"><span class="arial 15 azul negrita">Consejero Regional</span></td>
       
  </tr>
  <tr>
   <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Total de Actas</span></td>
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Contabilizadas</span></td>
         <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Procesadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Contabilizadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Procesadas</span></td>

  </tr>
  <tr>
      <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tmesas_asig_cons,0,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tactas_com_cons,0,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right" ><span class="arial 15 negrita">
      <?=number_format($_tactas_proc_cons,0,'.',',')?>
    </span></td>
   <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_com_cons,3,'.',',')?>
    </span></td>
    
        <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_proc_cons,3,'.',',')?>
    </span></td>
 

  </tr>
</table>
<br><br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" colspan="5"><span class="arial 15 azul negrita">Municipal Provincial</span></td>
  </tr>
  <tr>
      <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Total de Actas</span></td>
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Contabilizadas</span></td>
         <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Procesadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Contabilizadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Procesadas</span></td>

  </tr>
  <tr>
    <td class="borde_celda" align="right" ><span class="arial 15 negrita">
      <?=number_format($_tmesas_asig_prov,0,'.',',')?>
    </span></td>
      <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tactas_com_prov,0,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tactas_proc_prov,0,'.',',')?>
    </span></td>
        <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_com_prov,3,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_proc_prov,3,'.',',')?>
    </span></td>

  </tr>
</table>
<br><br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" colspan="5"><span class="arial 15 azul negrita">Municipal Distrital</span></td>
  </tr>
  <tr>
      <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Total de Actas</span></td>
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Contabilizadas</span></td>
         <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Procesadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Contabilizadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Procesadas</span></td>

  </tr>
  <tr>
    <td class="borde_celda" align="right" ><span class="arial 15 negrita">
      <?=number_format($_tmesas_asig_dist,0,'.',',')?>
    </span></td>
        <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tactas_com_dist,0,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tactas_proc_dist,0,'.',',')?>
    </span></td>
      <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_com_dist,3,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_proc_dist,3,'.',',')?>
    </span></td>

  
  </tr>
</table>
<br><br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" colspan="5"><span class="arial 15 azul negrita">Refer&eacute;ndum</span></td>
  </tr>
  <tr>
      <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Total de Actas</span></td>
    <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Contabilizadas</span></td>
         <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">Actas Procesadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Contabilizadas</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20"><span class="arial 15 azul negrita">% Actas Procesadas</span></td>
  </tr>
  <tr>
    <td class="borde_celda" align="right" ><span class="arial 15 negrita">
      <?=number_format($_tmesas_asig_ref,0,'.',',')?>
    </span></td>
        <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tactas_com_ref,0,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_tactas_proc_ref,0,'.',',')?>
    </span></td>
      <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_com_ref,3,'.',',')?>
    </span></td>
    <td class="borde_celda" align="right"><span class="arial 15 negrita">
      <?=number_format($_pactas_proc_ref,3,'.',',')?>
    </span></td>
  
  </tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p><br>
  <span class="ubiactual" style="display:none"><b>*	&nbsp;&nbsp;La ONPE sigue a la espera de las resoluciones pendientes de los JEE y del JNE para llegar al 100% en actas contabilizadas.</b>
  <br>
  </span></p>
<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>