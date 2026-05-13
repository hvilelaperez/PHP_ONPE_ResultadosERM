<?php require ("../librerias/expira.onpe"); ?>
<?php require ("../config/config.php"); ?>
<?php require ("../config/start_cache.onpe"); ?>
<?php require ("../librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script languaje="javascript" src="../javascript/seguridad_header.js"></script>
<script languaje="javascript" src="../javascript/seguridad_body.js"></script>
<script language="javascript">
function consultar(){
	if(typeof document.frmubigeo.region!="undefined"){
		if (document.frmubigeo.region.value == 'T' ){
			alert("Seleccione una region");
			document.frmubigeo.region.focus();
			return false;
		}
		window.parent.top.frames["contexto"].document.formulario.region.value=document.frmubigeo.region.value;
	}	
	
	/*if(typeof document.frmubigeo.prov!="undefined")
		window.parent.top.frames["contexto"].document.formulario.prov.value=document.frmubigeo.prov.value;
	if(typeof document.frmubigeo.dist!="undefined")
		window.parent.top.frames["contexto"].document.formulario.dist.value=document.frmubigeo.dist.value;*/
	window.parent.top.frames["contexto"].document.formulario.submit();	
}
function evtRegion(){
	document.frmubigeo.submit();
}
function noChange(){
	if(typeof document.frmubigeo.region!="undefined")
		document.frmubigeo.region.disabled=true;
	if(typeof document.frmubigeo.buscar1!="undefined")
		document.frmubigeo.buscar1.disabled=true;
}
</script>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" type="text/css" href="../css/default.css">
</head>
<body>
<?
//echo $_REQUEST["region"]."---".$_REQUEST["prov"]."---";
?>
<form name="frmubigeo" method="get" action="provincias_x_region.php" onSubmit="javascript:noChange()">
<table  border="0" align="center">
  <tr>
    <td align="center" class="arial_contenido_negrita" nowrap>&nbsp;</td>
    <td align="center" class="arial_contenido_negrita" nowrap>
    <td align="center" class="arial_contenido_negrita" nowrap>
	
	</td>
 
  </tr>
  <tr>
  	<td align="center" class="arial_contenido_negrita" nowrap>Región&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td align="center">
	<select name="region" class="combo" onChange="javascript:evtRegion();">
	      <option value="T" <?php if(	$_REQUEST["region"]=="T" || empty($_REQUEST["region"])	){?>selected<?php } ?>>Seleccione</option>
<?php 
	$consulta	=	"SELECT CCODI_REGION,TDESC_REGION FROM CAT_REGION WHERE CCODI_REGION NOT IN ('R14000','R14026','R14027','R14028','R14029','R14030')  ORDER BY 2";
	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){

?>
      <option value="<?=$fila['CCODI_REGION']?>" <?php if(	$_REQUEST["region"]==$fila['CCODI_REGION']	){?>selected<?php } ?>><?=$fila['TDESC_REGION']?></option>
<?php	
		}
?>
    </select>	</td>


<?php
	cerrar($conexion);
?>	

    <td align="center"><input type="button" name="buscar1" value="Consultar" class="combo" onClick="javascript:consultar()"></td>
  </tr>
  <tr>
    <td colspan="4" class="arial_contenido">&nbsp;</td>
    </tr>
</table>
</form>
</body>
</html>
<?php require ("../config/end_cache.onpe"); ?>