<?php require ("../librerias/expira.onpe"); ?>
<?php require ("../config/config.php"); ?>
<?php require ("../config/start_cache.onpe"); ?>
<?php require ("../librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";									//DEFINIMOS EL RS
?>
<html>
<script languaje="javascript" src="../javascript/seguridad_header.js"></script>
<script languaje="javascript" src="../javascript/seguridad_body.js"></script>
<script language="javascript">
function evtAmbi(){
	if(typeof document.frmubigeo.dpto !="undefined")
		document.frmubigeo.dpto.value=null;
	if(typeof document.frmubigeo.prov !="undefined")
		document.frmubigeo.prov.value=null;
	if(typeof document.frmubigeo.dist !="undefined")
		document.frmubigeo.dist.value=null;
	if(typeof document.frmubigeo.local !="undefined")
		document.frmubigeo.local.value=null;
	document.frmubigeo.action='ubigeo_acta.php';
	document.frmubigeo.submit();
}
function evtDpto(){
	if(typeof document.frmubigeo.prov !="undefined")
		document.frmubigeo.prov.value=null;
	if(typeof document.frmubigeo.dist !="undefined")
		document.frmubigeo.dist.value=null;
	if(typeof document.frmubigeo.local !="undefined")
		document.frmubigeo.local.value=null;
	document.frmubigeo.action='ubigeo_acta.php';
	document.frmubigeo.submit();
}
function evtProv(){
	if(typeof document.frmubigeo.dist !="undefined")
		document.frmubigeo.dist.value=null;
	if(typeof document.frmubigeo.local !="undefined")
		document.frmubigeo.local.value=null;
	document.frmubigeo.action='ubigeo_acta.php';
	document.frmubigeo.submit();
}
function evtDist(){
	if(typeof document.frmubigeo.local !="undefined")
		document.frmubigeo.local.value=null;
	document.frmubigeo.action='ubigeo_acta.php';
	document.frmubigeo.submit();
}
function evtLocal(){
	if(typeof document.frmubigeo.local !="undefined" && typeof document.frmubigeo.local !="T")
		document.frmubigeo.action='ubigeo_acta.php';
	document.frmubigeo.submit();
}
function evtSubmit(){
	if(typeof document.frmubigeo.ambi!="undefined")
		window.parent.top.frames["contexto"].document.formulario2.ambi.value=document.frmubigeo.ambi.value;
	if(typeof document.frmubigeo.dpto!="undefined")
		window.parent.top.frames["contexto"].document.formulario2.dpto.value=document.frmubigeo.dpto.value;
	if(typeof document.frmubigeo.prov!="undefined")
		window.parent.top.frames["contexto"].document.formulario2.prov.value=document.frmubigeo.prov.value;
	if(typeof document.frmubigeo.dist!="undefined")
		window.parent.top.frames["contexto"].document.formulario2.dist.value=document.frmubigeo.dist.value;
	if(typeof document.frmubigeo.local !="undefined" && typeof document.frmubigeo.local !="T")
		window.parent.top.frames["contexto"].document.formulario2.local.value=document.frmubigeo.local.value;
	window.parent.top.frames["contexto"].document.formulario2.submit();	
}
function noChange(){
	if(typeof document.frmubigeo.dpto!="undefined")
		document.frmubigeo.dpto.disabled=true;
	if(typeof document.frmubigeo.prov!="undefined")
		document.frmubigeo.prov.disabled=true;
	if(typeof document.frmubigeo.dist!="undefined")
		document.frmubigeo.dist.disabled=true;
	if(typeof document.frmubigeo.local!="undefined")
		document.frmubigeo.local.disabled=true;
	if(typeof document.frmubigeo.buscar1!="undefined")
		document.frmubigeo.buscar1.disabled=true;
}
</script>
<script languaje="javascript" src="../javascript/seguridad_header.js"></script>
<script languaje="javascript" src="../javascript/seguridad_body.js"></script>
<link rel="stylesheet" type="text/css" href="../css/default.css">
<body>
<form name="frmubigeo" method="get" action="ubigeo_acta.php" onSubmit="javascript:noChange()">
<table  border="0" align="center">
  <tr>
    <td colspan="2" class="arial_titulo" nowrap="nowrap">B&uacute;squeda de actas por local de votaci&oacute;n :</td>
  </tr>
  <tr>
  	<td colspan="2" height="4"></td>
  </tr>
	<tr>
    <td align="center" class="arial_contenido_negrita"><div align="left">
      Ambito
      </div></td>
	<td align="center">
	  <div align="left">
	    <select name="ambi" class="combo" onChange="javascript:evtAmbi();" style="width:165px">
          <option value="T" <?php if($_REQUEST["ambi"]=="T" || empty($_REQUEST["ambi"])	){?>selected<?php } ?>>ELIJA OPCI&Oacute;N</option>          
          <option value="P" <?php if($_REQUEST["ambi"]=="P"){?>selected<?php } ?>>PERU</option>          
          <option value="E" <?php if($_REQUEST["ambi"]=="E"){?>selected<?php } ?>>EXTRANJERO</option>          
        </select>
	    </div></td></tr>
	<tr>
    <tr>
<?php 
if(	$_REQUEST["ambi"]!="T" && !empty($_REQUEST["ambi"])	){
?>	
    <td align="center" class="arial_contenido_negrita"><div align="left">
      <?php 
	  if($_REQUEST["ambi"]=="P"){	?>Departamento<?php 
	  		$filtro_ambito="SUBSTR(CCODI_UBIGEO,1,1)<>'9' AND ";
	  }else{	?>	Continente <?php 
	  		$filtro_ambito="SUBSTR(CCODI_UBIGEO,1,1)='9' AND ";
	  }?>		
      </div></td>
	<td align="center">
	  <div align="left">
	    <select name="dpto" class="combo" onChange="javascript:evtDpto();" style="width:165px">
          <option value="T" <?php if(	$_REQUEST["dpto"]=="T" || empty($_REQUEST["dpto"])	){?>selected<?php } ?>>ELIJA OPCI&Oacute;N</option>
          <?php 
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_DEP FROM CAT_UBIGEO WHERE CCODI_UBIGEO LIKE '%0000' AND ".$filtro_ambito."
					 CCODI_UBIGEO NOT IN ('000000') ORDER BY T_DESC_DEP";					 
	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){
?>
          <option value="<?=$fila['CCODI_UBIGEO']?>" <?php if(	$_REQUEST["dpto"]==$fila['CCODI_UBIGEO']	){?>selected<?php } ?>>
          <?=$fila['T_DESC_DEP']?>
          </option>
          <?php	
		}
?>
        </select>
	    </div></td></tr>
	<tr>
<?php 
if(	$_REQUEST["dpto"]!="T" && !empty($_REQUEST["dpto"])	){
?>	
    <td align="center" class="arial_contenido_negrita"><div align="left">
      <?php 
	  if($_REQUEST["ambi"]=="P"){	?>	Provincia <?php } 
	  else{	?>	Pais <?php } ?>		
      </div></td>
	<td align="center"><div align="left">
	  <select name="prov" class="combo" onChange="javascript:evtProv();" style="width:165px">
	    <option value="T" <?php if(	$_REQUEST["prov"]=="T" || empty($_REQUEST["prov"])	){?>selected<?php } ?>>ELIJA OPCI&Oacute;N</option>
	    <?php	
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_PROV FROM CAT_UBIGEO WHERE CCODI_UBIGEO LIKE '".substr($_REQUEST["dpto"],0,2)."%' AND 
					 SUBSTR(CCODI_UBIGEO,3,2)!='00' AND SUBSTR(CCODI_UBIGEO,5,2)='00' ORDER BY T_DESC_DEP";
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
	</div></td></tr>
	<tr>
<?php 
if(	$_REQUEST["prov"]!="T" && !empty($_REQUEST["prov"])	){
	if(!empty($_REQUEST["dpto"]) && !empty($_REQUEST["prov"]) ){
?>	
    <td align="center" class="arial_contenido_negrita"><div align="left">
      <?php 
	  if($_REQUEST["ambi"]=="P"){	?>	Distrito <?php } 
	  else{	?>	Ciudad <?php } ?>	
      </div></td>
    <td align="center"><div align="left">
<select name="dist" class="combo" onChange="javascript:evtDist();">
  <option value="T"  <?php if(	$_REQUEST["dist"]=="T" || empty($_REQUEST["dist"])	){?>selected<?php } ?>>ELIJA OPCI&Oacute;N</option>
  <?php	
	$consulta	=	"SELECT CCODI_UBIGEO,T_DESC_DIST FROM CAT_UBIGEO WHERE CCODI_UBIGEO LIKE '".substr($_REQUEST["prov"],0,4)."%' AND 
					 SUBSTR(CCODI_UBIGEO,5,2)!='00' ORDER BY T_DESC_DIST";
	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){
?>
  <option value="<?=$fila['CCODI_UBIGEO']?>" <?php if(	$_REQUEST["dist"]==$fila['CCODI_UBIGEO']	){?>selected<?php } ?>>
  <?=$fila['T_DESC_DIST']?>
  </option>
  <?php 
		}
?>
</select>
    </div></td></tr>
	<tr>
<?php 
	}
?>
<?php 
if(	$_REQUEST["dist"]!="T" && !empty($_REQUEST["dist"])	){
	if(!empty($_REQUEST["dpto"]) && !empty($_REQUEST["prov"]) ){
?>	
    <td align="center" class="arial_contenido_negrita" nowrap><div align="left">
      Local de Votaci&oacute;n
      </div></td>
    <td align="center"><div align="left">

<select name="local" class="combo" onChange="javascript:evtLocal();">
  <option value="T"  <?php if(	$_REQUEST["dist"]=="T" || empty($_REQUEST["dist"])	){?>selected<?php } ?>>ELIJA OPCI&Oacute;N</option>
  <?php	
	$consulta = "
	  SELECT DISTINCT
	  CL.CCODI_LOCAL,
	  TM.CCODI_UBIGEO,
	  CL.TNOMB_LOCAL 
	  FROM CAT_LOCAL CL,TAB_MESA TM 
	  WHERE TM.CCODI_UBIGEO LIKE '".$_REQUEST["dist"]."'
	  AND TRIM(CL.CCODI_LOCAL)=TRIM(TM.CCODI_LOCAL)
	  AND TM.CNUME_MESA=TM.CNUME_MESA_MADRE
	  ORDER BY TNOMB_LOCAL
	";

	$rs			=	consultar($conexion, $consulta);		
		while($fila	=	extraer($rs)){
?>
  <option value="<?=$fila['CCODI_LOCAL']?>" <?php if(	$_REQUEST["local"]==$fila['CCODI_LOCAL']	){?>selected<?php } ?>>
  <?=$fila['TNOMB_LOCAL']?>
  </option>
  <?php 
		}
?>
</select>
    </div></td></tr>
	<tr>
<?php 
	}
	//echo $consulta;
?>
    <td align="center">&nbsp;</td>
<?php
	}
	}
	}
}	
?>	
    <td align="center">
<?php 
	if(	$_REQUEST["local"]!="T" && !empty($_REQUEST["local"])	){?>
	<input type="button" name="buscar1" value="Consultar" class="combo" onClick="javascript:evtSubmit()">
<?php
	} 
?></td>
  </tr>
  <tr>
    <td colspan="5" class="arial_contenido">&nbsp;</td>
    </tr>
</table>
</form>
</body></html>
<?php require ("../config/end_cache.onpe"); ?>