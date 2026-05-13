<?php require ("librerias/expira.onpe"); ?>
<?php require ("config/config.php"); ?>
<?php //require ("../config/start_cache.onpe"); ?>
<?php require ("librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script languaje="javascript" src="javascript/seguridad_header.js"></script>
<script languaje="javascript" src="javascript/seguridad_body.js"></script>

<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" type="text/css" href="css/default.css">
</head>
<body>
<?php 

function obtiene_imagenes($ruta){
	$imagenes = glob($ruta."/*.TIF");
	return count($imagenes);
}

	$consulta	=	"select x.ccent_compu,x.tdesc_compu, 
(select count(*) as mesas  from cab_acta_ref r where R.CCENT_COMPU= x.CCENT_COMPU AND R.CESTADO_PROC_ACTA <> '8' ) as referendum,
(select count(*) as mesas  from cab_acta_muni_prov r where R.CCENT_COMPU= x.CCENT_COMPU AND R.CESTADO_PROC_ACTA <> '8') as municipal,
(select count(*) as mesas  from cab_acta_reg r where R.CCENT_COMPU= x.CCENT_COMPU AND R.CESTADO_PROC_ACTA <> '8') as regional,
(SELECT COUNT(CNUME_RESOL) AS RESOLUCIONES FROM DET_LOTE_RES D where d.CCENT_COMPU= x.CCENT_COMPU ) as resoluciones
from cat_ccomputo x where x.ccent_compu<>'C14000' order by  substr(x.ccent_compu,3)+0
";
	$rs			=	consultar($conexion, $consulta);		
	echo '<br><table align="center" class="borde_tabla" cellpadding="0" style="font-size:12px;font-family:verdana" cellspacing="0">';
	echo '<tr bgcolor="#CCCCCC"><td class="borde_celda" colspan=2><span class="arial 16 negrita azul">CENTRO DE COMPUTO</span></td><td class="borde_celda"><span class="arial 16 negrita azul">ACTAS</span></td><td class="borde_celda"><span class="arial 16 negrita azul">IMAGENES ACTAS</span></td><td class="borde_celda"><span class="arial 16 negrita azul">RESOLUCIONES</span></td><td class="borde_celda"><span class="arial 16 negrita azul">IMAGENES RESOLUCIONES</span></td></tr>';
	while($fila	=	extraer($rs)){
		//$fila['CCODI_REGION']
		
		$total1 = $fila['REFERENDUM']+$fila['MUNICIPAL']+$fila['REGIONAL'];
		$total2 = obtiene_imagenes(_PATH_IMG.'AC/'.$fila['CCENT_COMPU']."/RMF");
		$total3 = obtiene_imagenes(_PATH_IMG.'RE/'.$fila['CCENT_COMPU']."/RMF");
		
		$x1=$x1+$total1;
		$x2=$x2+$total2;
		$x3=$x3+$fila['RESOLUCIONES'];
		$x4=$x4+$total3;
		
		echo "<tr>"."<td class=\"borde_celda\">".$fila['CCENT_COMPU']."</td>"."<td class=\"borde_celda\">".$fila['TDESC_COMPU']."</td>"."<td class=\"borde_celda\">".$total1."</td>"."<td class=\"borde_celda\">&nbsp;".$total2."</td>"."<td class=\"borde_celda\">".$fila['RESOLUCIONES']."</td>"."<td class=\"borde_celda\">".$total3."</td></tr>";
	}
	echo "<tr bgcolor=\"#CCCCCC\"><td class=\"borde_celda\" colspan=\"2\"><b>TOTALES</b></td>"."<td class=\"borde_celda\">".$x1."</td>"."<td class=\"borde_celda\">".$x2."</td>"."<td class=\"borde_celda\">".$x3."</td>"."<td class=\"borde_celda\">".$x4."</td>"."</tr>";
	
	echo "</table>";
?>
</body>
</html>
<?php //require ("../config/end_cache.onpe"); ?>