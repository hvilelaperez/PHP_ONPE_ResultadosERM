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
	if(typeof document.frmubigeo.dpto!="undefined"){
		if(document.frmubigeo.dpto.value=='T'){
			alert("Seleccione un departamento");
			document.frmubigeo.dpto.focus();
			return false;
		}
		window.parent.top.frames["contexto"].document.formulario.dpto.value=document.frmubigeo.dpto.value;
	}	
	if(typeof document.frmubigeo.prov!="undefined"){
		if(document.frmubigeo.prov.value=='T'){
			alert("Seleccione una provincia");
			document.frmubigeo.prov.focus();
			return false;
		}
		window.parent.top.frames["contexto"].document.formulario.prov.value=document.frmubigeo.prov.value;
	}	
	if(typeof document.frmubigeo.dist!="undefined"){
		if(document.frmubigeo.dist.value=='T'){
			alert("Seleccione un distrito");
			document.frmubigeo.dist.focus();
			return false;
		}
		window.parent.top.frames["contexto"].document.formulario.dist.value=document.frmubigeo.dist.value;	
	}
	window.parent.top.frames["contexto"].document.formulario.submit();	
}
function evtDpto(){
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
	if(typeof document.frmubigeo.dpto!="undefined")
		document.frmubigeo.dpto.disabled=true;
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
<form name="frmubigeo" method="get" action="ubigeo_dist_mun.php" onSubmit="javascript:noChange()">
<table  border="0" align="center">
  <tr>
    <td align="center" class="arial_contenido_negrita" nowrap>Departamento</td>
    <td align="center" class="arial_contenido_negrita" nowrap>
<?php 
	if($_REQUEST["dpto"]!='T' && !empty($_REQUEST["dpto"])	){
?>	
	Provincia
<?
}
?>	
	</td>
   <td align="center" class="arial_contenido_negrita" nowrap>
<?php 
	if($_REQUEST["prov"]!='T' && !empty($_REQUEST["prov"])	){
?>	
	Distrito
<?
}
?>	
   </td>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
	<td align="center">
	<select name="dpto" class="combo" onChange="javascript:evtDpto();">
       <option value="T"  <?php if(	$_REQUEST["dpto"]=="T" || empty($_REQUEST["dpto"])	){?>selected<?php } ?>>Seleccione</option>
<?php 
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_DEP FROM CAT_UBIGEO WHERE CCODI_UBIGEO LIKE '%0000' AND SUBSTR(CCODI_UBIGEO,1,1)<>'9' AND CCODI_UBIGEO NOT IN ('000000') ORDER BY T_DESC_DEP";
	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){

?>
      <option value="<?=$fila['CCODI_UBIGEO']?>" <?php if(	$_REQUEST["dpto"]==$fila['CCODI_UBIGEO']	){?>selected<?php } ?>><?=$fila['T_DESC_DEP']?></option>
<?php	
		}
?>
    </select>	</td>
    <td align="center">
<?php 
	if($_REQUEST["dpto"]!='T' && !empty($_REQUEST["dpto"])	){
?>	
	<select name="prov" class="combo" onChange="javascript:evtProv();">
      <option value="T"  <?php if(	$_REQUEST["prov"]=="T" || empty($_REQUEST["prov"])	){?>selected<?php } ?>>Seleccione</option>
<?php	
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_PROV FROM CAT_UBIGEO WHERE CCODI_UBIGEO LIKE '".substr($_REQUEST["dpto"],0,2)."%' AND 
					 SUBSTR(CCODI_UBIGEO,3,2)!='00' AND SUBSTR(CCODI_UBIGEO,5,2)='00' ORDER BY T_DESC_PROV";
	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){
?>	  <option value="<?=$fila['CCODI_UBIGEO']?>" <?php if(	$_REQUEST["prov"]==$fila['CCODI_UBIGEO']	){?>selected<?php } ?>><?=$fila['T_DESC_PROV']?></option>
<?php 
		}
?>    </select>
<?php
	}
?>	</td>
    <td align="center">
<?php 
	if($_REQUEST["prov"]!='T' && !empty($_REQUEST["prov"])	){		 
?>	
	<select name="dist" class="combo">
      <option value="T"  <?php if(	$_REQUEST["dist"]=="T" || empty($_REQUEST["dist"])	){?>selected<?php } ?>>Seleccione</option>
<?php	
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_DIST FROM CAT_UBIGEO WHERE CCODI_UBIGEO LIKE '".substr($_REQUEST["prov"],0,4)."%' AND 
					 SUBSTR(CCODI_UBIGEO,5,2)!='00' AND
				    (BCAPITAL_UBIGEO is null or BCAPITAL_UBIGEO='00')
					 ORDER BY T_DESC_DIST
					 ";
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
?>	</td>
<?php
//	echo $consulta."<br />";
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