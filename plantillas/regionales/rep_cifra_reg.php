<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php require ("../../librerias/reporte_encabezado.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
$consulta	=	"";									//DEFINIMOS LA CONSULTA SQL
$rs			=	"";								//DEFINIMOS EL RS

$curl	=	'';
if(isset($_REQUEST["region"]) && $_REQUEST["region"]!=''){
	$curl.="&region=".$_REQUEST["region"];
}

$_filtro2 = $_REQUEST["region"];
?>
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/default.css" rel="stylesheet" type="text/css">
<script language="javascript">
function detalle(id){
	obj=document.getElementById(id);
	if(obj.style.display == 'none'){
		obj.style.display = 'inline';
	}else{
		obj.style.display = 'none';
	}
}
</script>
<script language="javascript" src="../../javascript/seguridad_header.js" type="text/javascript"></script>
</head>
<body style="background-repeat:no-repeat; background-position:center;" background="../../imagenes/site/logoagua.jpg" bgproperties="FIXED">
<script language="javascript" src="../../javascript/seguridad_body.js" type="text/javascript"></script>
<form name="formulario" target="_self" action="rep_cifra_reg.php" method="get">
<div align="center">
  <?  $txt_titulo="CIFRA REPARTIDORA PARA CONSEJEROS REGIONALES";?>
  <? include ("encabezado_reporte.php");?>
  <? include ("encabezado_avance_pres.php");?>
</div>
<div align="center">
  <iframe id="ifrmubigeo" src="../provincias_x_region.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe>
</div>
<!----------------------------------------------------------------------->
<?php
if( !empty($_REQUEST["region"]) ){ //Inicio del If Principal
?>
<table align="center" class="borde_tabla" width="60%">
  <tr bgcolor="#CCCCCC">
    <td height="30" nowrap class="borde_celda"><div align="center" class="arial 16 negrita azul">Provincia</div></td>
    <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Actas<br>
      Contabilizadas</div></td>
    <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">% Actas<br>
      Contabilizadas</div></td>
    <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Actas<br>
      Procesadas</div></td>
    <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">% Actas<br>
      Procesadas</div></td>
    <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Cupos</div></td>
    <td class="borde_celda" nowrap><div align="center" class="arial 16 negrita azul">Detalle</div></td>
  </tr>
  <? 
$_codi_region = $_REQUEST["region"];
require("rep/rep_cifra_reg_con.php");?>
  <?php
$rs	=	consultar($conexion, $consulta1);		
//echo $consulta1;
while($fila	=	extraer($rs)){
$_ubigeo = $fila["CCODI_PROV"];
?>
  <tr>
    <td class="borde_celda" style="padding:6px" nowrap><span class="arial 16 negrita">
      <?=$fila["TDESC_PROV"]?>
    </span></td>
    <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
      <?=number_format($fila["TOT_ACTAS_COMPUTADAS"],0,'.','')?>
    </span></div></td>
    <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
      <?=number_format($fila["PORC_ACTAS_COMPUTADAS"],3,'.','')?>
    </span></div></td>
    <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
      <?=number_format($fila["TOT_ACTAS_PROCESADAS"],0,'.','')?>
    </span></div></td>
    <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
      <?=number_format($fila["PORC_ACTAS_PROCESADAS"],3,'.','')?>
    </span></div></td>
    <td class="borde_celda" style="padding:6px" nowrap><div align="right"><span class="arial 16 negrita">
      <?=number_format($fila["NTOT_CUPOS"],0,'.','')?>
    </span></div></td>
    <td class="borde_celda" style="padding:6px" nowrap align="center"><img src="../../imagenes/site/lupa.gif" border="0" onClick="javascript:detalle('<?=$_ubigeo?>')" style="cursor:hand" align="absmiddle"></td>
  </tr>
  <tr>
    <td colspan="7"><!------------------------------------>
      <table id="<?=$_ubigeo?>" cellpadding="0" cellspacing="0" class="borde_tabla" align="left" style="display:none" >
        <tr  bgcolor="#CCCCCC">
          <td class="borde_celda"><div align="center" class="arial 14 negrita azul">Organizaci&oacute;n Pol&iacute;tica</div></td>
          <td class="borde_celda"><div align="center" class="arial 14 negrita azul">Votos<br>
            Válidos</div></td>
          <td class="borde_celda"><div align="center" class="arial 14 negrita azul">N&deg; Autoridades<br>
            Consejeros<br>
            Regionales</div></td>
        </tr>
        <?php
	require("rep/rep_cifra_reg_con.php");
	//echo $consulta2;
	$rs2	=	consultar($conexion, $consulta2);		
	while($fila2	=	extraer($rs2)){
	?>
        <!---------------------------->
        <tr>
          <td class="borde_celda" nowrap="nowrap"><div align="left"><span class="arial 14 negrita">
            <?=$fila2["TDESC_AGRUPOL"]?>
          </span></div></td>
          <td class="borde_celda" nowrap="nowrap"><div align="center"><span class="arial 14 negrita">
            <?=number_format($fila2["NTOT_VOTOS"],0,'.',',')?>
          </span></div></td>
          <td nowrap="nowrap" class="borde_celda"><div align="right"><span class="arial 14 negrita">
            <?=$fila2["CONCEJO"]?>
          </span></div></td>
        </tr>
        <!---------------------------->
        <?php 
	} 
	?>
      </table>
      <!------------------------------------></td>
  </tr>
  <?php 
} 
?>
</table>
<br>
<br>
<span class="ubiactual"><b>*	&nbsp;&nbsp;Esta información esta sujeta a cambios hasta no completar el 100% del cómputo.</b>
<br>
</span>

<?php
} //Fin del If principal
?>
<input type="hidden" name="region">
</form>
<?php 	cerrar($conexion);?>
</body>
</html>
<?php require ("../../config/end_cache.onpe"); ?>