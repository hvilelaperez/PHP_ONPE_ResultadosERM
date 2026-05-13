<?php require ("../../librerias/expira.onpe"); ?>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
$tval_acta	=	"";
if(isset($_REQUEST['cnume_acta'])){
	$tval_acta="El acta número ".$_REQUEST['cnume_acta']."	no participa en esta elección";	
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script language="javascript" src="../../javascript/general.js"></script>
<script language="javascript">
function validar(){
	var strNumMesa;
    strMesa = trim(document.formulario.cnume_acta.value);
	if(strMesa=='' || strMesa.length != 6){
		alert("Ingrese un número de acta válido");
		document.formulario.cnume_acta.focus();
		return false;
	}
	var patt1=/\D/g;
	res=patt1.test(strMesa.replace(' ',''));
	if(res){
		alert('Ingrese un número de acta válido');
		document.formulario.cnume_acta.focus();
		return false;
	}    
	document.formulario.submit();
}

</script>
<title>Elecciones Regionales, Municipales y Referendum 2010</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../../javascript/seguridad_header.js"></script>
</head>
<body>
<script language="javascript" src="../../javascript/seguridad_body.js"></script>
<div align="center">
  <?  $txt_titulo="CONSULTA DE ACTAS ELECTORALES";?>
  <? include ("encabezado_reporte.php");?>
</div>
<br>
<br>
<table  border="0" align="center">
<form name="formulario" method="get" action="rep_mesas_det.php">
  <tr>
    <td colspan="3" class="arial_titulo">B&uacute;squeda por N&uacute;mero de Acta : </td>
  </tr>
  <tr>
    <td class="arial_contenido">Ingrese el n&uacute;mero de acta </td>
    <td><input type="text" name="cnume_acta" class="combo" maxlength="6" size="12" onKeyPress="return validarSoloNumeros(event)"></td>
    <td><input name="buscar" type="button" class="combo" id="buscar" value="Consultar" onClick="javascript:validar()"></td>
  </tr>
  </form>
  <tr>
    <td colspan="3" class="azul12"><div align="center"><?=$tval_acta?></div></td>
  </tr>
</table>
<form name="formulario2" target="_self" action="rep_mesas.php" method="get">
<input type="hidden" name="ambi">
<input type="hidden" name="dpto">
<input type="hidden" name="prov">
<input type="hidden" name="dist">
<input type="hidden" name="local">
<div align="center">
  <iframe src="../ubigeo_acta.php" width="650" height="250" frameborder="0" scrolling="no"> Necesita IE 6.0 o un navegador mas actualizado </iframe>
</div>
</form>
</body>
<?php cerrar($conexion);?>
</html>
<?php require ("../../config/end_cache.onpe"); ?>