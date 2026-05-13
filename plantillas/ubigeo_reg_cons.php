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
	if(typeof document.frmubigeo.prov!="undefined"){
		if(document.frmubigeo.prov.value=='T'){
			alert("Seleccione una provincia");
			document.frmubigeo.prov.focus();
			return false;
		}
		window.parent.top.frames["contexto"].document.formulario.prov.value=document.frmubigeo.prov.value;
	}	
	/*if(typeof document.frmubigeo.prov!="undefined")
		window.parent.top.frames["contexto"].document.formulario.prov.value=document.frmubigeo.prov.value;*/
	if(typeof document.frmubigeo.dist!="undefined")
		window.parent.top.frames["contexto"].document.formulario.dist.value=document.frmubigeo.dist.value;	
	window.parent.top.frames["contexto"].document.formulario.submit();	
}
function evtRegion(){
	if(typeof document.frmubigeo.prov !="undefined")
		document.frmubigeo.prov.value=null;
	if(typeof document.frmubigeo.dist !="undefined")
		document.frmubigeo.dist.value=null;
	document.frmubigeo.submit();
}
function evtProv(){
	if(typeof document.frmubigeo.dist !="undefined")
		document.frmubigeo.dist.value=null;
	document.frmubigeo.submit();
}
function noChange(){
	if(typeof document.frmubigeo.region!="undefined")
		document.frmubigeo.region.disabled=true;
	if(typeof document.frmubigeo.prov!="undefined")
		document.frmubigeo.prov.disabled=true;
	if(typeof document.frmubigeo.dist!="undefined")
		document.frmubigeo.dist.disabled=true;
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
<form name="frmubigeo" method="get" action="ubigeo_reg_cons.php" onSubmit="javascript:noChange()">
<table  border="0" align="center">
  <tr>
    <td align="center" class="arial_contenido_negrita" nowrap>Región</td>
    <td align="center" class="arial_contenido_negrita" nowrap>
	<?php 
	if(	$_REQUEST["region"]!="T" && !empty($_REQUEST["region"])	){
	?>	
		Provincia
	<?php
	}
	?>
	</td>
    <td align="center" class="arial_contenido_negrita" nowrap>
	<?php 
	if(	$_REQUEST["prov"]!="T" && !empty($_REQUEST["prov"])	){
	?>	
		Distrito
	<?php
	}
	?>
	</td>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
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
    <td align="center">
<?php 
	if( $_REQUEST["region"]!="T" && !empty($_REQUEST["region"])	){
?>
<select name="prov" class="combo" onChange="javascript:evtProv();">
	<option value="T" <?php if(	$_REQUEST["prov"]=="T" || empty($_REQUEST["prov"])	){?>selected<?php } ?>>Seleccione</option>
  <?php	
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_PROV FROM CAT_UBIGEO WHERE  CCODI_REGION='".$_REQUEST["region"]."' 
					 AND SUBSTR(CCODI_UBIGEO,3,2)!='00' AND SUBSTR(CCODI_UBIGEO,5,2)='00' AND CCODI_UBIGEO NOT IN ('140100')
					ORDER BY T_DESC_PROV";
	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){
?>
  <option value="<?=$fila['CCODI_UBIGEO']?>" <?php if(	$_REQUEST["prov"]==$fila['CCODI_UBIGEO']	){?>selected<?php } ?>>
  <?=$fila['T_DESC_PROV']?>
  </option>
  <?php 
		}
?>
</select>
<?php
	}
?>	</td>
    <td align="center">
<?php 
	if(	$_REQUEST["prov"]!="T" && !empty($_REQUEST["prov"])	){
?>	
	
	<select name="dist" class="combo">
      <option value="T"  <?php if(	$_REQUEST["dist"]=="T" || empty($_REQUEST["dist"])	){?>selected<?php } ?>>TODOS</option>
<?php	
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_DIST FROM CAT_UBIGEO WHERE CCODI_REGION='".$_REQUEST["region"]."' AND  
					 CCODI_UBIGEO LIKE '".substr($_REQUEST["prov"],0,4)."%' AND
				     SUBSTR(CCODI_UBIGEO,5,2)!='00' ORDER BY T_DESC_DIST";
	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){
?>
	  <option value="<?=$fila['CCODI_UBIGEO']?>" <?php if(	$_REQUEST["dist"]==$fila['CCODI_UBIGEO']	){?>selected<?php } ?>><?=$fila['T_DESC_DIST']?></option>
<?php 
		}
?>
    </select>
	<?php

	}
?></td>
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