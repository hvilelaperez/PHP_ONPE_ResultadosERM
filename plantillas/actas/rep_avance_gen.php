<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$_filtro2 = $_REQUEST["eleccion"];
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<html>
<head>
<title>Elecciones Municipales y Regionales 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js" type="text/javascript"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js" type="text/javascript"></script>
<div align="center">
  <?  $txt_titulo="AVANCE DE ACTAS PROCESADAS ";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance.php");?>
</div>
<br>
<table cellpadding="0" cellspacing="0" border="0" align="center">
	<tr>
	 <td align="center"><a href="rep_avance_gen.php?eleccion=1" target="_self" class="ubigeo">Elección Presidente Regional</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center"><a href="rep_avance_gen.php?eleccion=2" target="_self" class="ubigeo">Elección Consejero Regional</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center"><a href="rep_avance_gen.php?eleccion=3" target="_self" class="ubigeo">Elección Municipal Provincial</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
     	 <td align="center"><a href="rep_avance_gen.php?eleccion=4" target="_self" class="ubigeo">Elección Municipal Distrital</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	 <td align="center"><a href="rep_avance_gen.php?eleccion=5" target="_self" class="ubigeo">Referéndum</a>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	</tr>
</table>
<table align="center" class="borde_tabla">
<tr bgcolor="#CCCCCC">
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Departamento</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Total de <br>Actas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Contabilizadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Contabilizadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Procesadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Procesadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Observadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Observadas</div></td>
</tr>
<? require("rep/rep_avance_gen_con.php");?>
<?php
$rs	=	consultar($conexion, $consulta1);	
while($fila	=	extraer($rs)){
	$_tot_actas+=$fila["TOTAL_MESAS_HABIL"];
	$_tot_actas_compu+=$fila["TOT_ACTAS_COMPUTADAS"];
	$_tot_actas_proce+=$fila["TOT_ACTAS_PROCESADAS"];
	$_tot_actas_obs+=$fila["TOT_ACTAS_OBS"];	//$_ubigeo=substr($fila["CCODI_UBIGEO"],0,2);
?>
<tr>
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita"><?=$fila["TDESC_UBIGEO"]?></span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOTAL_MESAS_HABIL"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_ACTAS_COMPUTADAS"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$fila["TOT_ACTAS_COMPUTADAS"]/$fila["TOTAL_MESAS_HABIL"],3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_ACTAS_PROCESADAS"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$fila["TOT_ACTAS_PROCESADAS"]/$fila["TOTAL_MESAS_HABIL"],3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($fila["TOT_ACTAS_OBS"],0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$fila["TOT_ACTAS_OBS"]/$fila["TOTAL_MESAS_HABIL"],3,'.',',')?></span></div></td>
</tr>
<?php } ?>
<tr bgcolor="#CCCCCC">
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita">Totales:</span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_compu,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$_tot_actas_compu/(($_tot_actas==0)?1:$_tot_actas),3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_proce,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$_tot_actas_proce/(($_tot_actas==0)?1:$_tot_actas),3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_obs,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format(100*$_tot_actas_obs/(($_tot_actas==0)?1:$_tot_actas),3,'.',',')?></span></div></td>
</tr>
</table>
<P></P>
<? if ($_filtro2=='5'){?>
<TABLE align="center" class="borde_tabla">
<tr>
<td colspan="8"><div align="center" class="Arial 15 azul negrita">Residentes en el Extranjero</div></td>
</tr>
<tr bgcolor="#CCCCCC">
  <td class="borde_celda"><div align="center" class="Arial 15 azul negrita">Continente</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Total de <br>Actas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Contabilizadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Contabilizadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Procesadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Procesadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Observadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Observadas</div></td>
 </tr>
<p>
<? $rs2	=	consultar($conexion, $consulta2);	
while($fila	=	extraer($rs2)){
	$mesas_ext=$fila["TOTAL_MESAS_HABIL"];
	$_tot_actas_ext+=$mesas_ext;
	$actas_compu_ext=$fila["TOT_ACTAS_COMPUTADAS"];
	$actas_proc_ext=$fila["TOT_ACTAS_PROCESADAS"];
	$actas_obs_ext=$fila["TOT_ACTAS_OBS"];
	
	$_tot_actas_compu_ext+=$actas_compu_ext;
	$_tot_actas_proce_ext+=$actas_proc_ext;
	$_tot_actas_obs_ext+=$actas_obs_ext;
	    
	/*if($mesas_ext==0){ $porc_actas_compu_ext=0; $porc_actas_proc_ext=0; 
	$porc_actas_obs_ext=0; 	}
	elseif($mesas_ext!=0){$porc_actas_compu_ext=100*$actas_compu_ext/$mesas_ext;
	$porc_actas_proc_ext=100*$actas_proc_ext/$mesas_ext;
	$porc_actas_obs_ext=100*$actas_obs_ext/$mesas_ext;	}*/
?>
 <tr>
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita"><?=$fila["TDESC_UBIGEO"]?></span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?= number_format($mesas_ext,0,'.',',');?></span></div></td>  
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?= number_format($actas_compu_ext,0,'.',',');?>  </span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?= number_format(100*$actas_compu_ext/(($mesas_ext==0)?1:$mesas_ext),3,'.',',');?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?= number_format($actas_proc_ext,0,'.',',');?></span></div></td>  
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?= number_format(100*$actas_proc_ext/(($mesas_ext==0)?1:$mesas_ext),3,'.',',');?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?= number_format($actas_obs_ext,0,'.',',');?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?= number_format(100*$actas_obs_ext/(($mesas_ext==0)?1:$mesas_ext),3,'.',',');?></span></div></td>
 </tr>
 <? }

$t_porc_compu_ext=100*$_tot_actas_compu_ext/(($_tot_actas_ext==0)?1:$_tot_actas_ext);
$t_porc_proc_ext=100*$_tot_actas_proce_ext/(($_tot_actas_ext==0)?1:$_tot_actas_ext);
$t_porc_obs_ext=100*$_tot_actas_obs_ext/(($_tot_actas_ext==0)?1:$_tot_actas_ext);


 ?>
 <tr bgcolor="#CCCCCC">
  <td class="borde_celda" style="border-right-style:none"><span class="arial 16 negrita">Totales:</span></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_ext,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_compu_ext,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($t_porc_compu_ext,3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_proce_ext,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($t_porc_proc_ext,3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($_tot_actas_obs_ext,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($t_porc_obs_ext,3,'.',',')?></span></div></td>
</tr> 
  </table>
<?   
$t_actas=$_tot_actas+$_tot_actas_ext;   $t_actas_compu=$_tot_actas_compu+$_tot_actas_compu_ext;   $t_actas_proce=$_tot_actas_proce+$_tot_actas_proce_ext;   $t_actas_obs=$_tot_actas_obs+$_tot_actas_obs_ext;

$p_actas_compu=100*$t_actas_compu/(($t_actas==0)?1:$t_actas);
$p_actas_proce=100* $t_actas_proce/(($t_actas==0)?1:$t_actas);
$p_actas_obs=100* $t_actas_obs/(($t_actas==0)?1:$t_actas);
?>
  <br>
  <TABLE align="center" class="borde_tabla">
<tr>
<td colspan="7"><div align="center" class="Arial 15 azul negrita">Pais + Extranjero</div></td>
</tr>
<tr bgcolor="#CCCCCC">
  <td class="borde_celda"><div align="center" class="Arial 15 azul negrita">Total de<br>Actas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Contabilizadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Contabilizadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Procesadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Procesadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">Actas<br>Observadas</div></td>
  <td nowrap class="borde_celda"><div align="center" class="Arial 15 azul negrita">% Actas<br>Observadas</div></td>
 </tr>
 <tr>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($t_actas,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($t_actas_compu,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
  <?=number_format($p_actas_compu,3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($t_actas_proce,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
  <?=number_format($p_actas_proce,3,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita"><?=number_format($t_actas_obs,0,'.',',')?></span></div></td>
  <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
  <?=number_format($p_actas_obs,3,'.',',')?></span></div></td>
 </tr>
 </TABLE>
 
 
 
 <? } ?>
 
 <span class="ubiactual" style="display:none"><b>* La ONPE sigue a la espera de las resoluciones pendientes de los JEE y del JNE para llegar al 100% en actas computadas.</b>
 </span>

<br><span  class="arial_contenido" style="color:#CC0000;font-size:11px"> * El total de actas observadas puede incluir actas contabilizadas con votos impugnados . 

<br>
&nbsp;

</span><?php 	cerrar($conexion);?>     
</body></html>

<?php require ("../../config/end_cache.onpe"); ?>