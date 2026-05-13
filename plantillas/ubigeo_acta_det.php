<?php require ("../librerias/expira.onpe"); ?>
<?php require ("../config/config.php"); ?>
<?php require ("../config/start_cache.onpe"); ?>
<?php require ("../librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
$cnume_acta=$_REQUEST["cnume_acta"];
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script languaje="javascript" src="../javascript/seguridad_header.js"></script>
<script languaje="javascript" src="../javascript/seguridad_body.js"></script>
<script language="javascript">
function consultar(){
	//alert(window.parent.top.frames["contexto"].document.formulario.eleccion.value+' holasssssssss'); return false;
	if(typeof document.frmubigeo.eleccion!="undefined"){
		if (document.frmubigeo.eleccion.value == 'T' ){
			alert("Seleccione una eleccion");
			document.frmubigeo.eleccion.focus();
			return false;
		}
		window.parent.top.frames["contexto"].document.formulario.eleccion.value=document.frmubigeo.eleccion.value;
	}	

	switch(document.frmubigeo.eleccion.value) {
		case "1":
		  window.parent.top.frames["contexto"].document.formulario.action="rep_mesas_det_reg.php"; break;
		case "2":
		  window.parent.top.frames["contexto"].document.formulario.action="rep_mesas_det_mun.php"; break;
		case "3":
		  window.parent.top.frames["contexto"].document.formulario.action="rep_mesas_det_ref.php"; break;
	}
	//alert(window.parent.top.frames["contexto"].document.formulario.action);
	window.parent.top.frames["contexto"].document.formulario.submit();
	
}
function evtEleccion(){
	document.frmubigeo.submit();
}
function noChange(){
	if(typeof document.frmubigeo.eleccion!="undefined")
		document.frmubigeo.eleccion.disabled=true;
	if(typeof document.frmubigeo.buscar1!="undefined")
		document.frmubigeo.buscar1.disabled=true;
}
</script>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" type="text/css" href="../css/default.css">
</head>
<body>
<form name="frmubigeo" method="get" action="ubigeo_acta_det.php" onSubmit="javascript:noChange()">
<table  border="0" align="center">
   <tr>
    <td align="center" class="arial_contenido_negrita" nowrap>&nbsp;</td>
    <td align="center" class="arial_contenido_negrita" nowrap></td>
   </tr> 
   <tr>
    <td align="center" class="arial_contenido_negrita" nowrap>Elección&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td align="center"><select name="eleccion" class="combo" onChange="javascript:consultar()" >
	  <option value="T" <?php if($_REQUEST["eleccion"]=="T" || empty($_REQUEST["eleccion"])	){?>selected<?php } ?>>Seleccione</option>
	  <?php 
	$consulta	=	"
	SELECT CNUME_ACTA, CCOPIA_ACTA, '1' AS ELECCION, 'REGIONALES' AS DESC_ELECCION
	  FROM CAB_ACTA_REG A WHERE A.CNUME_ACTA = '".$cnume_acta."'	UNION
	SELECT CNUME_ACTA, CCOPIA_ACTA, '1', 'REGIONALES'
	  FROM CAB_ACTA_CON A WHERE A.CNUME_ACTA = '".$cnume_acta."'	UNION
	SELECT CNUME_ACTA, CCOPIA_ACTA, '2', 'MUNICIPALES'
	  FROM CAB_ACTA_MUNI_PROV A WHERE A.CNUME_ACTA = '".$cnume_acta."'	  UNION
	SELECT CNUME_ACTA, CCOPIA_ACTA, '2', 'MUNICIPALES'
	  FROM CAB_ACTA_MUNI_DIST A WHERE A.CNUME_ACTA = '".$cnume_acta."'  	UNION
	SELECT CNUME_ACTA, CCOPIA_ACTA, '3', 'REFERÉNDUM'
	  FROM CAB_ACTA_REF A WHERE A.CNUME_ACTA = '".$cnume_acta."'";
	$rs	= consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){
?>
	  <option value="<?=$fila['ELECCION']?>" <?php if(	$_REQUEST["eleccion"]==$fila['ELECCION']	){?>selected<?php } ?>>
	    <?=$fila['DESC_ELECCION']?>
	    </option>
	  <?php	
		}
?>
	  </select> </td>
    
<?php
	cerrar($conexion);
?>	

    
  </tr>
  <tr>
    <td colspan="2" class="arial_contenido">&nbsp;</td>
    </tr>
</table>
</form>
</body>
</html>
<?php require ("../config/end_cache.onpe"); ?>