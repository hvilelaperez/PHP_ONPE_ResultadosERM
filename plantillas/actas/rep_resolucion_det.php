<?php //require ("../../librerias/expira.onpe"); ?>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$cnume_acta	=	$_REQUEST['cnume_acta'];
?>
<?php //VALIDACION DEL NUMERO DE ACTA
if ($cnume_acta!=''){
	if(!cadena_valida($cnume_acta,3)){
	header('Location: ./index.htm'); 
	}else{
	require ("rep/rep_resolucion_det_con.php");
	}
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script language="javascript">
function popUp(URL) {
day = new Date();
id = day.getTime();
eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=0,location=0,statusbar=0,menubar=0,resizable=1,width=800,height=600,left = 112,top = 84');");
}
</script>
<script language="javascript" src="../../javascript/general.js"></script>
<title>Elecciones Regionales y municipales 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js"></script>
</head>
<body>
<script language="javascript" src="../../javascript/seguridad_body.js"></script>
<div align="center">
  <?  $txt_titulo="RESOLUCIONES DEL ACTA N° ".$cnume_acta;?>
  <? include ("encabezado_reporte.php");?>
  <? //include ("encabezado_avance.php");?>
</div>
<br>
<br>
<table class="borde_tabla" border="0" cellpadding="0" cellspacing="0" align="center">
      <tr>
        <td colspan="6" align="left" nowrap><div align="center"><span class="arial_contenido_negrita">Lista de Resoluciones</span></div></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td class="borde_celda" align="center" nowrap><span class="azul12 negrita">N&uacute;mero <br>
        Resoluci&oacute;n </span></td>
        <td class="borde_celda" align="center" nowrap><span class="azul12 negrita">N&uacute;mero<br>
          JNE
        </span></td>
        <td class="borde_celda" align="center" nowrap><span class="azul12 negrita">Estado<br>
Resoluci&oacute;n</span></td>
        <td class="borde_celda" align="center" nowrap><span class="azul12 negrita">Elecci&oacute;n</span></td>
        <td class="borde_celda" align="center" nowrap><span class="azul12 negrita">Fecha<br>
          Emision</span></td>
        <td class="borde_celda" align="center" nowrap><span class="azul12 negrita">Imagen</span></td>
      </tr>
<?php
$rs1 = consultar ($conexion,$consulta1);
	while($fila1 = extraer($rs1)){
	   $_ccent_compu = $fila1["CCENT_COMPU"];
	   $_cnume_resol = $fila1["CNUME_RESOL"];
	   $_cnume_resol_jne = $fila1["CNUME_RESOL_JNE"];
	   $_fecha = $fila1["FECHA"];
	   $_cnume_acta = $fila1["CNUME_ACTA"];
	   $_eleccion = $fila1["ELECCION"];

	//FUNCION QUE NOS DEVUELVE LOS NOMBRES DE TODOS LOS ARCHIVOS DE UN DIR EN UN ARRAY
	//VERIFICAMOS SI EXISTE IMAGEN PARA EL ACTA EN ESTA ELECCION
		$_mostrar_img=false;
		$acta_imagen_ruta='';
		//SACAMOS EL CENTRO DE COMPUTO DEL ACTA
		$acta_imagen_ruta=_PATH_IMG."RE/".$_ccent_compu."/RMF/RERMF".$_cnume_resol.".TIF";//DIRECTORIO PARA LAS PRESIDENCIALES
		
		//echo "<!--".$acta_imagen_ruta."-->";
		
/*		$archivos = scan_Dir($_path_imagen_dir);
		$acta_imagen_ruta='';
		foreach ($archivos as $fileimg) {
			if( substr($fileimg,0,strlen($fileimg)-4) == $_path_imagen_dir."/REPCP".$fila2['CNUME_RESOL']  ){
				$acta_imagen_ruta=$fileimg;
				break;
			}
		}
*/	
	//echo $acta_imagen_ruta;
	if(file_exists($acta_imagen_ruta))	
	$_mostrar_img=true;
?>
	  <tr>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$_cnume_resol?></span></td>
        <td align="left" nowrap class="borde_celda"><span class="arial_contenido"><?=$_cnume_resol_jne?></span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido">Procesada</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido">
		<? switch($_eleccion){
				case '01' : echo "Elección Pres. y Vicep. Regional"; break;
				case '02' : echo "Elección Consejero Regional"; break;
				case '03' : echo "Elección Municipal Provincial"; break;
				case '04' : echo "Elección Municipal Distrital"; break;
			}
		?></span>
		</td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$_fecha?></span></td>
        <td align="center" nowrap class="borde_celda">
	<?php if($_mostrar_img){?>
	<img src="../../imagenes/site/lupa.gif" border="0" style="cursor:hand" onClick="javascript:popUp('genera_pdf.php?dir=<?=base64_encode($acta_imagen_ruta)?>')">
	<?php }else{?>
	<span class="arial_contenido">-</span>
	<?php }		?>		</td>
	  </tr>
<?php
	}
?>
</table>
</body>
<?php cerrar($conexion);?>
</html>
<?php 
$cache1->close();
?>
