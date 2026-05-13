<?php  //echo "holas"; 
require ("../../librerias/expira.onpe"); ?>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
$ccodi_local	=	$_REQUEST['local'];
$_filtro_ubi    =	$_REQUEST['dist'];
$ambito			=	$_REQUEST['ambi'];

//echo $ccodi_local."----".$_filtro_ubi."----".$ambito; //exit();
$_ccodi_ubigeo	=	"";
$_min_cnume_mesa=	"";
$_max_cnume_mesa=	"";
$_t_desc_dist	=	"";
$_t_desc_prov	=	"";
$_t_desc_dep	=	"";
$_tnomb_local	=	"";
$_ncol_list		=	0;
$no_acta		=	"";
?>
<?PHP //VALIDACION DEL NUMERO DE ACTA
if ($ccodi_local!=''){
	/*if(!cadena_valida($ccodi_local,3,8)){
		
		exit();
	header('Location: ./index.htm'); 
	}
	else {*/
	require ("rep/rep_mesas_con.php");
	$rs = consultar ($conexion,$consulta1);
		$num_filas = numFilas($rs);
		if($num_filas<1){ 
			//header('Location: ./index.htm');
			$no_acta="No se encontraron actas para este local";
		}
		else {
			$rs1 = consultar ($conexion,$consulta1);
			$fila1 = extraer($rs1);
			$_ccodi_ubigeo 	=	$fila1['CCODI_UBIGEO'];
			$_ccodi_local	=	$fila1['CCODI_LOCAL'];
			$_min_cnume_mesa=	$fila1['MIN_CNUME_MESA'];
			$_max_cnume_mesa=	$fila1['MAX_CNUME_MESA'];
			$_t_desc_dist	=	$fila1['T_DESC_DIST'];
			$_t_desc_prov	=	$fila1['T_DESC_PROV'];
			$_t_desc_dep	=	$fila1['T_DESC_DEP'];
			$_tnomb_local	=	$fila1['TNOMB_LOCAL'];
		}
	//}
}
?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script language="javascript" src="../../javascript/general.js"></script>
<title>Elecciones Regionales y Municipales 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js"></script>
<div align="center">
  <? $txt_titulo="CONSULTA LISTADO DE ACTAS POR LOCAL DE VOTACI&Oacute;N";?>
  <? include ("encabezado_reporte.php");?>
</div>
<br>
<?php
 if ($no_acta==""){ 
 ?>
<table  border="0" align="center">
  <tr>
    <td align="center" class="arial_contenido_negrita">Ambito:</td>
    <td align="center" class="arial_contenido"><?=($ambito=="P")?"PERU":"EXTRANJERO"?></td>
	<td width="8"></td>
    <td align="center" class="arial_contenido_negrita">
	<?php
    if($ambito=="P"){	?>Departamento:<?php } 
	else{	?>Continente:<?php } ?>    
    </td>
    <td align="center" class="arial_contenido"><?=$_t_desc_dep?></td>
	<td width="8"></td>
    <td align="center" class="arial_contenido_negrita">
	<?php
    if($ambito=="P"){	?>Provincia:<?php } 
	else{	?>País:<?php } ?> 
	</td>
    <td align="center" class="arial_contenido"><?=$_t_desc_prov?></td>
	<td width="8"></td>
    <td align="center" class="arial_contenido_negrita">
	<?php
    if($ambito=="P"){	?>Distrito:<?php } 
	else{	?>Ciudad:<?php } ?> 
    </td>
    <td align="center" class="arial_contenido"><?=$_t_desc_dist?></td>
  </tr>
  <tr>
    <td colspan="11" align="center"><span class="arial_contenido_negrita">
	Local del Votaci&oacute;n : </span><span class="arial_contenido"><?=$_tnomb_local?></span></td>
  </tr>
</table>
<?php } ?>
<?php
	require ("rep/rep_mesas_con.php");
	$rs2 = consultar ($conexion,$consulta2);
	$num_filas = numFilas($rs2);
?>
<table  class="borde_tabla" border="0" cellpadding="0" cellspacing="0" align="center">
      <tr>
        <td <?=cols_actas($num_filas)?> class="borde_celda" align="center"><span class="azul12 negrita">Listado de Mesas : 
		<?php
			if ($no_acta==""){ ?>
			 "<?=$_min_cnume_mesa?>" al "<?=$_max_cnume_mesa?>"
		<?php }	?></span></td>
      </tr>
	  <tr>
<?php
	if ($no_acta!=""){ ?>
<!--		<td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$no_acta?></span></td>-->
<?php	
	}
	$rs2 = consultar ($conexion,$consulta2);
	while($fila2 = extraer($rs2)){
	$_col_list++;
	//RUTINA PARA DETERMINAR SI TIENE IMAGEN
		$_path_imagen_dir=_PATH_IMG."AC/".$fila2['CCENT_COMPU']."/RMF";//DIRECTORIO PARA LAS IMAGENES
		//echo $_path_imagen_dir."<br>";
		$archivos = scan_Dir($_path_imagen_dir);
		//print_r($archivos);
		$acta_imagen_ruta='';
		foreach ($archivos as $fileimg) {
		//echo "<td>".$fileimg."</td>";
			if( (substr($fileimg,0,strlen($fileimg)-6) == $_path_imagen_dir."/ACRMF".$fila2['CCENT_COMPU'].$fila2['CNUME_MESA']) ){
				$acta_imagen_ruta=$fileimg;
				break;
			}
		}
		if(file_exists($acta_imagen_ruta))	
		$_color='bgcolor="#CCCCCC"';
		else
		$_color='';
	//FIN RUTINA
?>
        <td align="center" nowrap class="borde_celda" <?=$_color?> >
        <a href="rep_mesas_det.php?cnume_acta=<?=$fila2['CNUME_MESA']?>&eleccion=R" class="ubigeo" target="_self" <?=barra_estado()?>><?=$fila2['CNUME_MESA']?></a></td>
<?php 
		if (($_col_list%10)==0) { ?>
  </tr><TR>
<?php	
		}
	}
	?></TR>
      <tr>
        <td <?=cols_actas($num_filas)?>  align="right" nowrap> </td>
      </tr>
    </table>
<br>
<table  class="borde_tabla" border="0" cellpadding="0" cellspacing="0" align="center">
 <tr>
  <td bgcolor="#CCCCCC" class="borde_celda">&nbsp;&nbsp;</td>
  <td class="borde_celda"><span class="arial_contenido_negrita">Con imagen</span></td>  
 </tr>
 <tr>
  <td class="borde_celda">&nbsp;&nbsp;</td>
  <td class="borde_celda"><span class="arial_contenido_negrita">Sin imagen</span></td>  
 </tr>
</table>
</body>
<?php cerrar($conexion);?>
</html>
<?php 
$cache1->close();
//require ("../../config/end_cache.onpe");
?>