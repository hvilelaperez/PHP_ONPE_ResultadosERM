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
  <?  $txt_titulo="RESUMEN MUNICIPAL";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_mun.php");?>
</div>

<? require("rep/rep_resumen_mun_con.php");?>

<?php 
$rs	=	consultar($conexion, $consulta1);		
if($fila	=	extraer($rs)){
	$_telec_habil_reg		=	$fila["TOTAL_ELEC_HABIL"];//de tabmesa
	$_tmesas_asig_reg		=	$fila["TOT_MESAS_HABIL"];
	$_tactas_no_obs_reg		=	$fila["TOT_ACTAS_SIN_OBS"];
	$_pactas_proc_reg		=	$fila["PORC_ACTAS_PROCESADAS"];
	$_nelec_habil_reg		=	$fila["NELEC_HABIL_COMPU"];//TOTAL DE ELECTORES COMPUTADOS de cabacta
	$_tactas_obs_reg		=	$fila["TOT_ACTAS_OBS"];//mod 19072010 meaa agregado
	//$_pactas_por_proc_reg	=	$fila["PORC_ACTAS_POR_PROCESAR"];//mod 19072010 meaa agregado
	$_pactas_no_proc_reg	=	100 - number_format($_pactas_proc_reg,3,'.','');
	$_tot_vvalidos_reg		=	$fila["TOT_VVALIDOS_REG"];
	$_tot_vblanco_reg		=	$fila["TOT_VBLANCO_REG"];
	$_tot_vnulo_reg			=	$fila["TOT_VNULO_REG"];
	$_tot_vimpug_reg		=	$fila["TOT_VIMPUG_REG"];
}

$rs2	=	consultar($conexion, $consulta2);		//mod 19072010 meaa agregado
if($fila	=	extraer($rs2)){//mod 19072010 meaa agregado
	$_telec_habil_cons		=	$fila["TOTAL_ELEC_HABIL"];//mod 19072010 meaa agregado
	$_tmesas_asig_cons		=	$fila["TOT_MESAS_HABIL"];//mod 19072010 meaa agregado
	$_tactas_no_obs_cons	=	$fila["TOT_ACTAS_SIN_OBS"];//mod 19072010 meaa agregado
	$_pactas_proc_cons		=	$fila["PORC_ACTAS_PROCESADAS"];//mod 19072010 meaa agregado
	$_nelec_habil_cons		=	$fila["NELEC_HABIL_COMPU"];//TOT DE ELECT COMPUT de cabacta 
	//mod 19072010 meaa agregado 
	$_tactas_obs_cons		=	$fila["TOT_ACTAS_OBS"];//mod 19072010 meaa agregado
	//$_pactas_por_proc_cons	=	$fila["PORC_ACTAS_POR_PROCESAR"];//mod 19072010 meaa agregado	
	$_pactas_no_proc_cons	=	100 - number_format($_pactas_proc_cons,3,'.','');//mod 19072010 meaa agregado
	$_tot_vvalidos_cons		=	$fila["TOT_VVALIDOS_REG"];
	$_tot_vblanco_cons		=	$fila["TOT_VBLANCO_REG"];
	$_tot_vnulo_cons		=	$fila["TOT_VNULO_REG"];
	$_tot_vimpug_cons		=	$fila["TOT_VIMPUG_REG"];
}
$rs3	=	consultar($conexion, $consulta3);		//mod 20072010 meaa agregado
if($fila	=	extraer($rs3)){//mod 19072010 meaa agregado
	$_tot_part_reg			=	$fila["TOT_PARTICIPACION"];//mod 20072010 meaa agregado
	$_tot_ausent_reg		=	$fila["TOT_AUSENTISMO"];//mod 20072010 meaa agregado
	$_tot_elect_reg			=	$fila["TOT_ELECTORES"];//mod 20072010 meaa agregado
	$_porc_part_reg			=	$fila["PORC_PARTICIPACION_TOT"];//mod 20072010 meaa agregado
	$_porc_ausent_reg		=	$fila["PORC_AUSENTISMO_TOT"];//mod 20072010 meaa agregado
	$_porc_tot_reg			=	$fila["PORC_TOTAL"];//mod 20072010 meaa agregado
}
$rs4	=	consultar($conexion, $consulta4);		//mod 20072010 meaa agregado
if($fila	=	extraer($rs4)){//mod 19072010 meaa agregado
	$_tot_part_con			=	$fila["TOT_PARTICIPACION"];//mod 20072010 meaa agregado
	$_tot_ausent_con		=	$fila["TOT_AUSENTISMO"];//mod 20072010 meaa agregado
	$_tot_elect_con			=	$fila["TOT_ELECTORES"];//mod 20072010 meaa agregado
	$_porc_part_con			=	$fila["PORC_PARTICIPACION_TOT"];//mod 20072010 meaa agregado
	$_porc_ausent_con		=	$fila["PORC_AUSENTISMO_TOT"];//mod 20072010 meaa agregado
	$_porc_tot_con			=	$fila["PORC_TOTAL"];//mod 20072010 meaa agregado
}

?>
<br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
<tr >

<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" width="250" >
<span class="arial 15 azul negrita" > Resumen de<br>Avance de Escrutinio</span></td>

<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita">Municipal<br>Provincial</span></td>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita">Municipal<br>Distrital</span></td>
 </tr>
 
<tr>
  <td class="borde_celda" align="left" ><span class="arial 15 azul negrita">Total de Mesas</span></td>
<td class="borde_celda" align="right" ><span class="arial 15 negrita"><?=number_format($_tmesas_asig_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tmesas_asig_cons,0,'.',',')?></span></td>	
      
</tr>

<tr>
	<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Total de Actas no Observadas</span></td>
	<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_no_obs_reg,0,'.',',')?></span></td>
	<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_no_obs_cons,0,'.',',')?></span></td>	
</tr>
        
<tr>
	<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Total de Actas Observadas</span></td>
	<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_obs_reg,0,'.',',')?></span></td>
	<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tactas_obs_cons,0,'.',',')?></span></td>	
</tr> 
<tr>
	<td class="borde_celda" align="left"><span class="arial 15 azul negrita">% de Actas Procesadas</span></td>
	<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_pactas_proc_reg,3,'.','')?></span></td>
     <td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_pactas_proc_cons,3,'.','')?></span></td>     
                        
 </tr>
        
<tr>
			<td class="borde_celda" align="left"><span class="arial 15 azul negrita">% de Actas Por Procesar</span></td>
			<td class="borde_celda" align="right" width="175"><span class="arial 15 negrita"><?=number_format($_pactas_no_proc_reg,3,'.','')?></span></td>
      <td class="borde_celda" align="right" width="175"><span class="arial 15 negrita"><?=number_format($_pactas_no_proc_cons,3,'.','')?></span></td>      
		</tr>

</table>

<br>
<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">
<tr>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" width="250" ><span class="arial 15 azul negrita"> Participación Ciudadana</span></td>

        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita">Municipal <br>Provincial</span></td>
        <td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita">Municipal <br>Distrital</span></td>    
</tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Total de Electores</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_elect_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15  negrita"><?=number_format($_tot_elect_con,0,'.',',')?></span></td>
</tr>
<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Ciudadanos que votaron</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_part_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15  negrita"><?=number_format($_tot_part_con,0,'.',',')?></span></td></tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Ausentismo</span></td>
<td class="borde_celda" align="right"><span class="arial 15  negrita"><?=number_format($_tot_ausent_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_ausent_con,0,'.',',')?></span></td></tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">%Participación</span></td>
<td class="borde_celda" align="right"><span class="arial 15  negrita"><?=number_format($_porc_part_reg,3,'.','')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_porc_part_con,3,'.','')?></span></td></tr>
<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">%Ausentismo</span></td>
<td class="borde_celda" align="right" width="175" ><span class="arial 15 negrita"><?=number_format($_porc_ausent_reg,3,'.','')?></span></td>
<td class="borde_celda" align="right" width="175" ><span class="arial 15 negrita"><?=number_format($_porc_ausent_con,3,'.','')?></span></td></tr>

</table>

<br>

<table border="1" width="600" class="borde_tabla" align="center" cellpadding="0" cellspacing="0">

<tr>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" width="250"><span class="arial 15 azul negrita">Votos</span></td>  

<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita"> Municipal<br>Provincial</span></td>
<td class="borde_celda" align="center" bgcolor="#CCCCCC" height="20" ><span class="arial 15 azul negrita"> Municipal<br>Distrital</span></td>


</tr>
<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Votos Válidos</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vvalidos_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vvalidos_cons,0,'.',',')?></span></td>
</tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Votos Blancos</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vblanco_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vblanco_cons,0,'.',',')?></span></td>
</tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Votos Nulos</span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vnulo_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right"><span class="arial 15 negrita"><?=number_format($_tot_vnulo_cons,0,'.',',')?></span></td>
</tr>

<tr>
<td class="borde_celda" align="left"><span class="arial 15 azul negrita">Votos Impugnados</span></td>,
<td class="borde_celda" align="right" width="175" ><span class="arial 15 negrita"><?=number_format($_tot_vimpug_reg,0,'.',',')?></span></td>
<td class="borde_celda" align="right" width="175" ><span class="arial 15 negrita"><?=number_format($_tot_vimpug_cons,0,'.',',')?></span></td>
</tr>



</table>
<br>

<span class="ubiactual" style="display:none"><b>*	&nbsp;&nbsp;La ONPE sigue a la espera de las resoluciones pendientes de los JEE y del JNE para llegar al 100% en actas computadas.</b>
<br>

</span>

<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>