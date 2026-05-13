<?php 
//require ("../../librerias/expira.onpe"); 
$cnume_acta	=	$_REQUEST['cnume_acta'];
//echo "cnume_acta:".$cnume_acta."eleccion:".$eleccion;
if ($cnume_acta==''){
	header('Location: ./rep_acta.php'); 
} 
?>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
?>
<?php //VALIDACION DEL NUMERO DE ACTA

//echo "---->".$cnume_acta."---".$eleccion; exit();
		
if ($cnume_acta==''){
	header('Location: ./rep_acta.php'); 
}
else {
	if(!cadena_valida($cnume_acta,3)){
	header('Location: ./index.htm'); 
	}
	else {
		$curl.="&cnume_acta=".$cnume_acta."&eleccion=".$eleccion;
		
		require ("rep/rep_mesas_det_con.php");
		//echo "consulta<br>".$consulta; 
		$rs = consultar ($conexion,$consulta);
		$rs1 = consultar ($conexion,$consulta);		
			
		$num_filas = numFilas($rs);
		
		$fila1 = extraer($rs1);
		$ambito 		=	$fila1['AMBITO'];	
		
		//echo $num_filas."---".$eleccion; exit();
		if($num_filas==0){ 
			header('Location: ./rep_acta.php?cnume_acta='.$cnume_acta);
		}
	}
}
?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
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
<title>Elecciones Regionales, Municipales y Referendum 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js"></script>
<script language="javascript">
function load1(pdf_path){
	          this.acta_votos.location.href=pdf_path+'#page=1&pagemode=none&toolbar=0&scrollbar=0&navpanes=0&statusbar=0&viewrect=602,681,70,70&zoom=114';
}
function load2(pdf_path){
	this.acta_votos_prov_dist.location.href=pdf_path+'#page=1&pagemode=none&toolbar=0&scrollbar=0&navpanes=0&statusbar=0&viewrect=1152,681,70,70&zoom=114';
}
</script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js"></script>
<form name="formulario" method="get" action="rep_mesas_det.php" target="_self">
<div align="center">
  <?  $txt_titulo="DETALLE DE ACTA DE ESCRUTINIO";?>
  <? include ("encabezado_reporte.php");?>
</div>

<table border="0" align="center">
  <tr>
    <td align="left" class="arial_contenido_negrita" valign="middle">Mesa N&deg; </td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_titulo"><?=$cnume_acta?></td>
    <td><div align="center">
  <iframe id="ifrmubigeo" src="../ubigeo_acta_det.php?pid=1<?=$curl?>" frameborder="0" width="250" height="80" scrolling="no"></iframe>
</div></td>
  </tr>
</table>
<input type="hidden" name="cnume_acta" value="<?=$cnume_acta?>">
<input type="hidden" name="ambito" value="<?=$ambito?>">
<input type="hidden" name="eleccion" value="">
</form>
</body>
<?php cerrar($conexion);?>
</html>
<?php $cache1->close();?>