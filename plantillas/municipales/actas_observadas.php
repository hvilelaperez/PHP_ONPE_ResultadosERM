<?php
exit();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";
require ("rep/rep_actas_observadas_con.php");

$rs	=	consultar($conexion, $consulta);	

while($fila	=	extraer($rs)){
	switch($fila["CCODI_ODPE"]){
		case 'J14057'  : $_actas_obs_centro = $fila["TOT_ACTAS_OBS"];break;
		case 'J14058'  : $_actas_obs_norte = $fila["TOT_ACTAS_OBS"];break;
		case 'J14059'  : $_actas_obs_oeste = $fila["TOT_ACTAS_OBS"];break;
		case 'J14060'  : $_actas_obs_este = $fila["TOT_ACTAS_OBS"];break;
		case 'J14061'  : $_actas_obs_sur = $fila["TOT_ACTAS_OBS"];break;
	}
}

$_tot_actas_obs = $_actas_obs_centro + $_actas_obs_norte + $_actas_obs_oeste + $_actas_obs_este + $_actas_obs_sur;
		                
         //SUM (total_mesas_habil) tot_mesas
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<style type="text/css">
.borde_celda		{border:solid #333333 .5pt; padding:0cm 3.5pt 0cm 3.5pt}
.borde_celda_titulo		{border:solid  #FFFFFF .5pt; padding:0cm 3.5pt 0cm 3.5pt}
</style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Resumen de Actas</title>
</head>

<body >
<br />
<table align="center" bgcolor="#FFFFFF" width="1024" border="0" cellpadding="0" cellspacing="0" style="vertical-align:middle">
  <tr height="10"><td>&nbsp;</td></tr>
    <tr><td align="center" colspan="2" rowspan="3">
	  <div align="center"><img src="../../imagenes/site/logo_onpe.gif" border="0" width="100" height="62" align="absmiddle"></a></div></td>
    <td height="30" colspan="6" align="center" style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none">ELECCIONES MUNICIPALES 2010&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
  </tr>
      <tr>
    <td colspan="8" align="center" style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none">Departamento: Lima,&nbsp;&nbsp;&nbsp;Provincia: Lima&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
  </tr>
  <tr><td colspan="8" height="2">&nbsp;</td></tr>
  <tr>
    <td colspan="8" align="center" style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:19px;text-decoration:none">ESTADO DE ACTAS OBSERVADAS POR LAS<br>OFICINAS DESCENTRALIZADAS DE PROCESOS ELECTORALES</td></tr>
    <tr><td colspan="8" height="2">&nbsp;</td></tr>
<tr><td colspan="8"><? include ("encabezado_avance_obs_prov.php");?></td></tr>
<tr><td colspan="8" height="2">&nbsp;</td></tr>
  <!--<tr height="35">
    <td align="center" style="font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif">&nbsp;</td>
    <td align="center" style="font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif">&nbsp;</td>
    <td align="center" style="font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif">&nbsp;</td>
    <td align="center" style="font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif">&nbsp;</td>
    <td align="center" style="font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif">&nbsp;</td>
    <td colspan="2" bgcolor="#1E5099" align="center" class="borde_celda" wrap="wrap" style="color:#FFF; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:16px;text-decoration:none">DETALLE ACTAS OBSERVADAS</td>
    <td align="center" style="font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif">&nbsp;</td>
  </tr>-->
  <tr height="55">
    <td width="13">&nbsp;</td>
    <td width="33" bgcolor="#1E5099" align="left" class="borde_celda" wrap="wrap" style="color:#FFF; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:16px;text-decoration:none">ID</td>
    <td width="154" bgcolor="#1E5099" align="center" class="borde_celda" wrap="wrap" style="color:#FFF; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:16px;text-decoration:none" >ODPE</td>
    <td width="146" bgcolor="#1E5099" align="center" class="borde_celda" wrap="wrap" style="color:#FFF; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:16px;text-decoration:none">TOTAL ACTAS</td>
    <td width="212" bgcolor="#1E5099" align="center" class="borde_celda" wrap="wrap" style="color:#FFF; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:16px;text-decoration:none"> ACTAS<br />OBSERVADAS</td>
    <!--<td width="225" bgcolor="#1E5099" align="center" class="borde_celda" wrap="wrap" style="color:#FFF; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:16px;text-decoration:none">Actas a resolver<br />
      por el JEE</td>-->
    <td width="227" align="center" bgcolor="#1E5099" class="borde_celda" style="color:#FFF; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:16px;text-decoration:none" wrap="wrap">Actas resueltas por<br />
      el JEE<br> y contabilizadas</td>
    <td width="14">&nbsp;</td>
  </tr>
  <tr height="35">
    <td>&nbsp;</td>
    <td align="left" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><span style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >1</span></td>
    <td align="left" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >LIMA NORTE</span></td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">8238</td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">2694</td>
    <!--<td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=$_actas_obs_norte?></td>-->
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=2694-$_actas_obs_norte?></td>
    <td>&nbsp;</td>
  </tr>
  <tr height="45">
    <td>&nbsp;</td>
    <td align="left" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >2</span></td>
    <td align="left" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >LIMA ESTE</span></td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">8221</td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">1691</td>
    <!--<td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=$_actas_obs_este?></td>-->
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=1691-$_actas_obs_este?></td>
    <td>&nbsp;</td>
  </tr>
  
  <tr height="45">
    <td>&nbsp;</td>
    <td align="left" class="borde_celda" style="color:#1E5099; font-weight:500; font-family: Verdana, Arial, Helvetica, sans-serif; font-size:20px; text-decoration:none;"><span style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >3</span></td>
    <td align="left" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >LIMA OESTE</span></td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">5978</td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">1334</td>
    <!--<td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=$_actas_obs_oeste?></td>-->
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=1334-$_actas_obs_oeste?></td>
    <td>&nbsp;</td>
  </tr>
  <tr height="45">
    <td>&nbsp;</td>
    <td align="left" class="borde_celda" style="color:#1E5099; font-weight:500; font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >4</span></td>
    <td align="left" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >LIMA SUR</span></td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">4899</td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">1481</td>
    <!--<td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=$_actas_obs_sur?></td>-->
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=1481-$_actas_obs_sur?></td>
    <td>&nbsp;</td>
  </tr>
  <tr height="35">
    <td>&nbsp;</td>
    <td align="left" class="borde_celda" style="color:#1E5099; font-weight:500; font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#1E5099; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >5</span></td>
    <td align="left" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >LIMA CENTRO</span></td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">4119</td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;">1185</td>
    <!--<td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=$_actas_obs_centro?></td>-->
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;"><?=1185-$_actas_obs_centro?></td>
    <td>&nbsp;</td>
  </tr>
  <tr height="40">
    <td>&nbsp;</td>
    <td colspan="2" align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >TOTALES</span></td>    
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >31455</span></td>
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" >8385</span></td>
    <!--<td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" ><?=$_tot_actas_obs?></span></td>-->
    <td align="center" class="borde_celda" style="color:#000; font-weight:500;font-family: Verdana, Arial, Helvetica, sans-serif; text-decoration:none;"><span style="color:#000; font-weight:bold;font-family: Verdana, Arial, Helvetica, sans-serif; font-size:18px;text-decoration:none;" ><?=8385-$_tot_actas_obs?></span></td>
    <td>&nbsp;</td>
  </tr>
</table>
<br>
<table width="90%" align="center">
  <tr valign="middle">
  <td colspan="2"><span class="arial_contenido">*&nbsp;&nbsp;&nbsp;Los distritos incluidos en cada ODPE son:</span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;- Lima Norte:</span></td>
  <td><span class="arial_contenido">Ancón, Carabayllo, Comas, Independencia, Los Olivos, Puente Piedra, San Martín de Porres y Santa Rosa</span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;- Lima Este:</span></td>
  <td><span class="arial_contenido">Ate, Chaclacayo, Cieneguilla, El Agustino, La Molina, Lurigancho, San Juan de Lurigancho, San Luis y Santa Anita</span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;- Lima Oeste:</span></td>
  <td><span class="arial_contenido">Barranco, Chorrillos, Magdalena del Mar, Miraflores, Pueblo Libre, San Borja, San Isidro, San Miguel, Santiago de Surco y Surquillo</span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;- Lima Sur:</span></td>
  <td><span class="arial_contenido">Lurin, Pachacamac, Pucusana, Punta Hermosa, Punta Negra, San Bartolo, San Juan de Miraflores, Santa María del Mar, Villa El Salvador y Villa María del Triunfo</span></td>
  </tr>
  <tr valign="middle">
  <td><span class="arial_contenido">&nbsp;&nbsp;&nbsp;&nbsp;- Lima Centro:</span></td>
  <td><span class="arial_contenido">Breña, Jesús María, La Victoria, Lince, Rímac y Lima    
  </span></td>
  </tr>

</table>
</body>
</html>