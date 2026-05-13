<?php 
//require ("../../librerias/expira.onpe"); 
$cnume_acta	=	$_REQUEST['cnume_acta'];
$eleccion	=	$_REQUEST['eleccion'];
if ($cnume_acta==''){
	header('Location: ./rep_acta_gen.onpe'); 
} 
?>
<?php require ("../../config/config.php"); ?>
<?php require ("../../config/start_cache.onpe"); ?>
<?php require ("../../librerias/funciones.onpe"); ?>
<?php
$conexion	=	conectar(_HOSTDB,_USERDB,_PASSDB);	//DEFINIMOS LA CONEXION
?>
<?php //VALIDACION DEL NUMERO DE ACTA

//echo $cnume_acta."---".$eleccion;
if ($cnume_acta==''){
	header('Location: ./rep_acta_gen.onpe'); 
}
else {
	if(!cadena_valida($cnume_acta,3)){
	header('Location: ./index.htm'); 
	}
	else {
	require ("rep/rep_mesas_det_con.php");
	if ($eleccion=='R'){
		//echo "consulta_cab_reg<br>".$consulta_cab_reg;
		$rs = consultar ($conexion,$consulta_cab_reg);
		$rs1 = consultar ($conexion,$consulta_cab_reg);
	}else if($eleccion=='M'){
		//echo "consulta_cab_mun<br>".$consulta_cab_mun;
		$rs = consultar ($conexion,$consulta_cab_mun);
		$rs1 = consultar ($conexion,$consulta_cab_mun);
	}else if($eleccion=='F'){
		//echo "consulta_cab_ref<br>".$consulta_cab_ref;
		$rs = consultar ($conexion,$consulta_cab_ref);
		$rs1 = consultar ($conexion,$consulta_cab_ref);
	}
	$num_filas = numFilas($rs);
		if($num_filas!=1){ 
		header('Location: ./rep_acta_gen.php?cnume_acta='.$cnume_acta);
		}
		else {
			$_nrows = 0;
			if($eleccion=='R' || $eleccion=='M'){
				$_nrows = 2;
			}elseif($eleccion=='F'){
				$_nrows = 1;			
			}
			//$rs1 = consultar ($conexion,$consulta_cab_reg);
			$fila1 = extraer($rs1);
			$_cnume_acta 		=	$fila1['CNUME_MESA'];
			$_ccodi_ubigeo 		=	$fila1['CCODI_UBIGEO'];
			$_cnume_copia_chk 	=	$fila1['CCOPIA_ACTA'];
			$_cnume_copia		=	substr($fila1['CCOPIA_ACTA'],0,2);
			$_t_desc_dep		=	$fila1['T_DESC_DEP'];
			$_t_desc_prov		=	$fila1['T_DESC_PROV'];
			$_t_desc_dist		=	$fila1['T_DESC_DIST'];
			$_tnomb_loca		=	$fila1['TNOMB_LOCAL'];
			$_tdire_local		=	$fila1['TDIRE_LOCAL'];
			$_nelec_habil		=	$fila1['NELEC_HABIL'];
			$_cestado_proc_1_txt	=	$fila1['ESTADO_1'];
			$_cestado_proc_2_txt	=	$fila1['ESTADO_2'];

			$_cestado_acta_1_txt	=	$fila1['ESTADO_NUM_1'];
			$_cestado_acta_2_txt	=	$fila1['ESTADO_NUM_2'];
			if($fila1['NCVAS']<0){ $_ncvas = "#"; }else{ $_ncvas = $fila1['NCVAS']; } 

			$_ccent_computo			=	$fila1['CCENT_COMPU'];
		
			if($fila1['ESTADO_1']!='')$_nrows++;
			if($fila1['ESTADO_2']!='')$_nrows++;
			
			$_nreso			=	$fila1['RESOLUCIONES'];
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
<title>Elecciones Regionales y Municipales 2010</title>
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
<div align="center">
  <?  $txt_titulo="DETALLE DE ACTA DE ESCRUTINIO";?>
  <? include ("encabezado_reporte.php");?>
</div>
<p><br>
  <?php
//  INICIALIZAMOS LAS VARIABLES
	$_mostrar_img=false;
	$_path_imagen='';
//	SACAMOS EL CENTRO DE COMPUTO DEL ACTA Y ARMAMOS LA RUTA DEL PDF PARA VER SI EXISTE
	$_path_imagen_dir=_PATH_IMG."AC/".$_ccent_computo;//DIRECTORIO PARA LAS IMAGENES
//	VERIFICAMOS SI EXISTE IMAGEN EN PDF PARA EL ACTA EN ESTA ELECCION
	//echo $_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.pdf';
	if(file_exists($_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.pdf')){
		$_mostrar_img = true;
		$acta_imagen_ruta = $_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.pdf';
		$_file_php = "acta_pdf.onpe";
	}else{
//  AHORA SI NO EXISTE INTENTAMOS GENERAR EL PDF DEL TIF SI ESTA DISPONIBLE LA IMAGEN EN TIF	
		if(file_exists($_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.tif')){
			$_mostrar_img = true;
			$acta_imagen_ruta = $_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.tif';
			$_file_php = "genera_pdf.onpe";
		}else{
//	SI NO EXISTE NI EL PDF NI EL TIF NO MOSTRAMOS NADA		
			$_mostrar_img=false;
		}
	}
?>
<form name="form1" method="get" action="rep_mesas_det.php" target="_self">
  <table border="0" align="center">
<tr>
  <td colspan="5" align="center" class="arial_contenido_negrita">Elecci&oacute;n:&nbsp;
    <select name="eleccion" class="combo" onChange="location.href='rep_mesas_det_gen.php?cnume_acta='+<?=$cnume_acta?>+'&eleccion='+this.value;">
    	<option value="R" <?php if($eleccion=='R'){?> selected <?php }?>>REGIONAL</option>
       	<option value="M" <?php if($eleccion=='M'){?> selected <?php }?>>MUNICIPAL</option>
       	<option value="F" <?php if($eleccion=='F'){?> selected <?php }?>>REFERÉNDUM</option>
    </select></td></tr>
  <tr>
    <td rowspan="<?=(12+$_nrows)?>" align="center" class="borde_celda" width="150" valign="middle">
	<?php 
	if($_mostrar_img){?>
	<div align="center">
		<img src="../../imagenes/site/acta.gif" border="0" width="148" height="210" style="cursor:hand" onClick="javascript:popUp('<?=$_file_php?>?dir=<?=base64_encode($acta_imagen_ruta)?>')"></div>
	    <?php }else{?>
        <div align="center">
		<img src="../../imagenes/site/acta.gif" border="0" width="148" height="210"></div>
	<!--<div class="azul12 negrita" align="center">Imagen no Disponible</div>-->
	<?php }?>	</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido_negrita">Mesa N&deg; </td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_titulo"><?=$_cnume_acta?></td>
  </tr>

  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido_negrita">N&deg; Copia</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_titulo"><?=$_cnume_copia_chk?></td>
  </tr>

  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_titulo" nowrap>INFORMACI&Oacute;N DE UBIGEO </td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
  </tr>

  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">Departamento:</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_t_desc_dep?></td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">Provincia:</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_t_desc_prov?></td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">Distrito:</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_t_desc_dist?></td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">Local de Votaci&oacute;n: </td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_tnomb_loca?></td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">Direcci&oacute;n:</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_tdire_local?></td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_titulo">INFORMACI&Oacute;N DE MESA </td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="center" class="arial_contenido">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">Electores H&aacute;biles: </td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_nelec_habil?></td>
  </tr>
<?php
if($eleccion=='R'){
	//if($_cestado_proc_1_txt!=''){
	?>  
		<tr>
		  <td align="center" class="arial_contenido">&nbsp;</td>
		  <td align="left" class="arial_contenido">Estado del acta (Pres. y Vicep.): </td>
		  <td align="center" class="arial_contenido">&nbsp;</td>
		  <td align="left" class="arial_titulo"><?=$_cestado_proc_1_txt?></td>
		</tr>
	  <?php
	//}
	//if($_cestado_proc_2_txt!=''){
	?>  
	  <tr>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_contenido">Estado del acta (Cons. Regional): </td>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_titulo"><?=$_cestado_proc_2_txt?></td>
	  </tr>
	<?php
	//}
}else if($eleccion=='M'){
	//if($_cestado_proc_1_txt!=''){
	?>  
	  <tr>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_contenido">Estado del acta (Provincial): </td>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_titulo"><?=$_cestado_proc_1_txt?></td>
	  </tr>
	<?php
	//}
	//if($_cestado_proc_2_txt!=''){
	?>  
	  <tr>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_contenido">Estado del acta (Distrital): </td>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_titulo"><?=$_cestado_proc_2_txt?></td>
	  </tr>
	<?php
	//}
}else if($eleccion=='F'){
	//if($_cestado_proc_1_txt!=''){
	?>  
	  <tr>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_contenido">Estado del acta (Referéndum): </td>
		<td align="center" class="arial_contenido">&nbsp;</td>
		<td align="left" class="arial_titulo"><?=$_cestado_proc_1_txt?></td>
	  </tr>
	<?php
	//}
}
?>  
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">Resoluciones del acta: </td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido">
	<?php if ($_nreso>0) { ?>
	 <a href="rep_resolucion_det.php?cnume_acta=<?=$_cnume_acta?>" <?=barra_estado()?> ><img src="../../imagenes/site/lupa.gif" border="0"></a>
	 <?php 
	 } 
	 else { 
	 ?>
	 No hay resoluciones para el acta seleccionada
	 <?php
	 }
	 ?>    </td>
  </tr>
  <tr>
    <td align="center"><SPAN class="azul12 negrita"></SPAN></td>
    <td align="left" class="arial_contenido" nowrap>Ciudadanos que votaron en el <b>Acta de Sufragio</b></td>
    <td align="left" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><b><?=$_ncvas?></b></td>
    <td align="left" class="arial_contenido">&nbsp;</td>
  </tr>
</table>
<br>
<table align="center" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td valign="top">&nbsp;
<!------------------------------------>
<?php 
require ("rep/rep_mesas_det_con.php");
if ($eleccion=='R'){
	//echo "consulta_det_reg<br>".$consulta_det_reg;
	$rs2 = consultar ($conexion,$consulta_det_reg);
	if($_cestado_proc_1_txt!='' && $_cestado_proc_2_txt!=''){
?> 
  <table class="borde_tabla" border="0" cellpadding="0" cellspacing="0" align="center" style="z-index:2">
      <tr>
        <td colspan="2" align="left" nowrap><span class="arial_contenido_negrita">TOTAL DE ELECTORES HÁBILES:</span></td>
        <td align="left" nowrap><span class="arial_contenido">
          <input type="text" name="txt_pres_cons" class="combo" readonly="yes" style="border: none; font-size:12px" size="8" align="absmiddle">
        </span></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td colspan="2" rowspan="2" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Organizaciones Pol&iacute;ticas</span></td>
        <td colspan="2"class="borde_celda" align="center" nowrap><span class="azul12 negrita">Total de<br> Votos</span></td>
		</tr>
      <tr bgcolor="#CCCCCC">
        <td height="20" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Reg</span></td>
        <td height="20" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Cons</span></td>
      </tr>
<?php
	$_ilegible_pres = false;
	$_ilegible_cons = false;
	while ($fila2 = extraer($rs2)){
			$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila2["SIMBOLO"];
			if(!file_exists($_tnomb_imagen_agrupol) )
			$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
			
			if($fila2['NVOTOS_PRES']=='#')
			$_ilegible_pres = true;
			
			if($fila2['NVOTOS_CONS']=='#')
			$_ilegible_cons = true;
			
			if($fila2['NVOTOS_PRES']!='#')
			$_tot_votos_pres = $_tot_votos_pres + $fila2['NVOTOS_PRES'];
			
			if($fila2['NVOTOS_CONS']!='#')
			$_tot_votos_cons = $_tot_votos_cons + $fila2['NVOTOS_CONS'];
			
			$_ele_hab_pres_cons = $fila2['NELEC_HABIL'];
				
		//RUTINA PARA EL FONDO DE LAS CELDAS		
		$_fondo_pres = '';
		$_fondo_cons = '';
	
		if($fila3['FONDO_CELDA_PRES']!='S')
			$_fondo_pres = ' bgcolor="#CCCCCC" ';
		if($fila3['FONDO_CELDA_CONS']!='S')	
			$_fondo_cons = ' bgcolor="#CCCCCC" ';
		//FIN RUTINA			

		if(empty($_fila_uno_pres_cons)){
		$_fila_uno_pres_cons = true;			
?>
		  <tr height="52">
			<td align="center" nowrap class="borde_celda"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" border="0" align="absmiddle">&nbsp;</td>
			<td align="left" class="borde_celda" width="250"><span class="arial_contenido"><?=$fila2['TDESC_AGRUPOL']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3" <?=$_fondo_prov?>>
            <span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_REG']?></span></td>            
            <td align="center" nowrap class="borde_celda" style="z-index:3" <?=$_fondo_dist?>>
            <span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_CON']?></span></td>
	      </tr>
<?php 	
		}else{
				if($fila2["CCODI_AGRUPOL"]!='80' && $fila2["CCODI_AGRUPOL"]!='81' && $fila2["CCODI_AGRUPOL"]!='82'){
?>	
		  <tr height="52">
			<td align="center" nowrap class="borde_celda"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" border="0" align="absmiddle">&nbsp;</td>
			<td align="left" class="borde_celda" width="250"><span class="arial_contenido"><?=$fila2['TDESC_AGRUPOL']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3 "><span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_PRES']?></span></td>
            <td align="center" nowrap class="borde_celda" style="z-index:3 "><span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_CONS']?></span></td>
		  </tr>		
<?php		
				}
				//BLANCOS
				if($fila2["CCODI_AGRUPOL"]=='80'){
?>
     <tr>
        <td align="center" nowrap >&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos en Blanco</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila2['NVOTOS_PRES']?></span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila2['NVOTOS_CONS']?></span></td>
      </tr>
<?php				
				}
				//NULOS
				if($fila2["CCODI_AGRUPOL"]=='81'){
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos Nulos</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila2['NVOTOS_PRES']?></span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila2['NVOTOS_CONS']?></span></td>
      </tr>
<?php 
				}		
				//IMPUGNADOS
				if($fila2["CCODI_AGRUPOL"]=='82'){
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos Impugnados</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila2['NVOTOS_PRES']?></span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila2['NVOTOS_CONS']?></span></td>
      </tr>
<?php				
				}
				//FIN
		}
	}
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap bgcolor="#CCCCCC" class="borde_celda"><span class="azul12 negrita">Total de votos emitidos</span></td>
        <td align="center" nowrap class="borde_celda" bgcolor="#CCCCCC"><span class="azul12 negrita">
          <?=($_ilegible_pres)?'':$_tot_votos_pres?>
        </span></td>
        <td align="center" nowrap class="borde_celda" bgcolor="#CCCCCC"><span class="azul12 negrita"><?=($_ilegible_cons)?'':$_tot_votos_cons?></span></td>
      </tr>
</table>
	<script language="javascript">
	if(typeof document.all.txt_pres_cons != "undefined"){
		document.all.txt_pres_cons.value = <?=$_ele_hab_pres_cons?>;
	}
	</script>
<?php
}
}
?>
<!------------------------------------>		
		</td>
		<td width="4">&nbsp;</td>
	  <td valign="top">&nbsp;
<!------------------------------------>	
<?php
//require ("rep/rep_mesas_det_con.php");
?>
<?php 
if($eleccion=='M'){	
	if($_cestado_proc_1_txt!='' && $_cestado_proc_2_txt!=''){
		//echo "consulta_det_mun<br>".$consulta_det_mun;
		$rs2 = consultar ($conexion,$consulta_det_mun);
?> 	
<table class="borde_tabla" border="0" cellpadding="0" cellspacing="0" align="center">
      <tr>
        <td colspan="2" align="left" nowrap><span class="arial_contenido_negrita">TOTAL DE ELECTORES HÁBILES:</span></td>
        <td colspan="2" align="left" nowrap><span class="arial_contenido"><input type="text" name="txt_prov_dist" class="combo" readonly="yes" style="border: none; font-size:12px" size="8" align="absmiddle"></span></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td colspan="2" rowspan="2" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Organizaciones Pol&iacute;ticas</span></td>
        <td colspan="2" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Total de<br> Votos</span></td>
		</tr>
      <tr bgcolor="#CCCCCC">
        <td height="20" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Prov</span></td>
        <td height="20" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Dist&nbsp;</span></td>
      </tr>
<?php

	$_ilegible_prov = false;
	$_ilegible_dist = false;
	while ($fila3 = extraer($rs2)){
			//IMAGEN DE LAS AGRUPACIONES
			if(substr($fila3["SIMBOLO"],strlen($fila3["SIMBOLO"])-3)=='gif'){		
				$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila3["SIMBOLO"];
				if(!file_exists($_tnomb_imagen_agrupol) )
					$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
			}else{
				$_tnomb_imagen_agrupol = "../../librerias/numero.onpe?_numero_img=".$fila3["SIMBOLO"];			
			}			
			
			
			if($fila3['NVOTOS_PROV']=='#')
			$_ilegible_prov = true;

			if($fila3['NVOTOS_DIST']=='#')
			$_ilegible_dist = true;
			
			
			if($fila3['NVOTOS_PROV']!='#')
			$_tot_votos_prov = $_tot_votos_prov + $fila3['NVOTOS_PROV'];
			
			if($fila3['NVOTOS_DIST']!='#')
			$_tot_votos_dist = $_tot_votos_dist + $fila3['NVOTOS_DIST'];

			
			$_ele_hab_prov_dist = $fila3['NELEC_HABIL'];

		//RUTINA PARA EL FONDO DE LAS CELDAS		
		$_fondo_dist = '';
		$_fondo_prov = '';
	
		if($fila3['FONDO_CELDA_PROV']!='S')
			$_fondo_prov = ' bgcolor="#CCCCCC" ';
		if($fila3['FONDO_CELDA_DIST']!='S')	
			$_fondo_dist = ' bgcolor="#CCCCCC" ';
		//FIN RUTINA			
				
		if(empty($_fila_uno_prov_dist)){
		$_fila_uno_prov_dist = true;
?>
		  <tr height="52">
			<td align="center" nowrap class="borde_celda"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" border="0" align="absmiddle">&nbsp;</td>
			<td align="left" class="borde_celda" width="250"><span class="arial_contenido"><?=$fila3['TDESC_AGRUPOL']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3 " <?=$_fondo_prov?> ><span class="arial_contenido" style="z-index:3 "><?=$fila3['NVOTOS_PROV']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3 " <?=$_fondo_dist?> ><span class="arial_contenido" style="z-index:3 "><?=$fila3['NVOTOS_DIST']?></span></td>
	      </tr>
<?php 	
		}else{
				if($fila3["CCODI_AGRUPOL"]!='80' && $fila3["CCODI_AGRUPOL"]!='81' && $fila3["CCODI_AGRUPOL"]!='82'){
?>	
		  <tr height="52">
			<td align="center" nowrap class="borde_celda"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" border="0" align="absmiddle">&nbsp;</td>
			<td align="left" class="borde_celda" width="250"><span class="arial_contenido"><?=$fila3['TDESC_AGRUPOL']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3 " <?=$_fondo_prov?> ><span class="arial_contenido" style="z-index:3 "><?=$fila3['NVOTOS_PROV']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3 " colspan="1" <?=$_fondo_dist?> ><span class="arial_contenido" style="z-index:3 "><?=$fila3['NVOTOS_DIST']?></span></td>
		  </tr>		
<?php		
				}
				//BLANCOS
				if($fila3["CCODI_AGRUPOL"]=='80'){
?>
     <tr>
        <td align="center" nowrap >&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos en Blanco</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_PROV']?></span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_DIST']?></span></td>
     </tr>
<?php				
				}
				//NULOS
				if($fila3["CCODI_AGRUPOL"]=='81'){
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos Nulos</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_PROV']?></span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_DIST']?></span></td>
      </tr>
<?php 
				}		
				//IMPUGNADOS
				if($fila3["CCODI_AGRUPOL"]=='82'){
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos Impugnados</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_PROV']?></span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_DIST']?></span></td>
      </tr>
<?php				
				}
				//FIN
		}
	}
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap bgcolor="#CCCCCC" class="borde_celda"><span class="azul12 negrita">Total de votos emitidos</span></td>
        <td align="center" nowrap bgcolor="#CCCCCC" class="borde_celda"><span class="azul12 negrita"><?=($_ilegible_prov)?'':$_tot_votos_prov?></span></td>
        <td align="center" nowrap bgcolor="#CCCCCC" class="borde_celda"><span class="azul12 negrita"><?=($_ilegible_dist)?'':$_tot_votos_dist?></span></td>
      </tr>
</table>
	<script language="javascript">
	if(typeof document.all.txt_prov_dist != "undefined"){
		document.all.txt_prov_dist.value = <?=$_ele_hab_prov_dist?>;
	}
	</script>
<?php }else{
	  //echo "consulta_det_mun<br>".$consulta_det_mun;
	  $rs2 = consultar ($conexion,$consulta_det_mun);
	?>
<!------------------------------------>		
<table class="borde_tabla" border="0" cellpadding="0" cellspacing="0" align="center" style="z-index:2 ">
      <tr>
        <td colspan="2" align="left" nowrap><span class="arial_contenido_negrita">TOTAL DE ELECTORES HÁBILES:</span></td>
        <td align="left" nowrap><span class="arial_contenido"><input type="text" name="txt_prov_dist" class="combo" readonly="yes" style="border: none; font-size:12px" size="8" align="absmiddle"></span></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td colspan="2" rowspan="2" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Organizaciones Pol&iacute;ticas</span></td>
        <td align="center" nowrap class="borde_celda"><span class="azul12 negrita">Total de<br> Votos</span></td>
		</tr>
      <tr bgcolor="#CCCCCC">
        <td height="20" class="borde_celda" align="center" nowrap><span class="azul12 negrita">Prov</span></td>
        </tr>
<?php
	$_ilegible_prov = false;
	while ($fila3 = extraer($rs2)){
			//IMAGEN DE LAS AGRUPACIONES
			if(substr($fila3["SIMBOLO"],strlen($fila3["SIMBOLO"])-3)=='gif'){		
				$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila3["SIMBOLO"];
				if(!file_exists($_tnomb_imagen_agrupol) )
					$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
			}else{
				$_tnomb_imagen_agrupol = "../../librerias/numero.onpe?_numero_img=".$fila3["SIMBOLO"];			
			}			
			
			if($fila3['NVOTOS_PROV']=='#')
			$_ilegible_prov = true;

			if($fila3['NVOTOS_PROV']!='#')
			$_tot_votos_prov = $_tot_votos_prov + $fila3['NVOTOS_PROV'];
			if($fila3['NVOTOS_DIST']!='#')
			$_tot_votos_dist = $_tot_votos_dist + $fila3['NVOTOS_DIST'];

			
			$_ele_hab_prov_dist = $fila3['NELEC_HABIL'];
			
		//RUTINA PARA EL FONDO DE LAS CELDAS		
		$_fondo_dist = '';
		$_fondo_prov = '';
	
		if($fila3['FONDO_CELDA_PROV']!='S')
			$_fondo_prov = ' bgcolor="#CCCCCC" ';
		if($fila3['FONDO_CELDA_DIST']!='S')	
			$_fondo_dist = ' bgcolor="#CCCCCC" ';
		//FIN RUTINA			
				
		if(empty($_fila_uno_prov)){
		$_fila_uno_prov = true;			
?>
		  <tr height="52">
			<td align="center" nowrap class="borde_celda"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" border="0" align="absmiddle">&nbsp;</td>
			<td align="left" width="250" class="borde_celda"><span class="arial_contenido"><?=$fila3['TDESC_AGRUPOL']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3 " <?=$_fondo_prov?> ><span class="arial_contenido" style="z-index:3 "><?=$fila3['NVOTOS_PROV']?></span></td>
		  </tr>
<?php 	
		}else{
				if($fila3["CCODI_AGRUPOL"]!='80' && $fila3["CCODI_AGRUPOL"]!='81' && $fila3["CCODI_AGRUPOL"]!='82'){
?>	
		  <tr height="52">
			<td align="center" nowrap class="borde_celda"><img src="<?=$_tnomb_imagen_agrupol?>" height="50" border="0" align="absmiddle">&nbsp;</td>
			<td align="left" width="250" class="borde_celda"><span class="arial_contenido"><?=$fila3['TDESC_AGRUPOL']?></span></td>
			<td align="center" nowrap class="borde_celda" style="z-index:3 " <?=$_fondo_prov?> ><span class="arial_contenido" style="z-index:3 "><?=$fila3['NVOTOS_PROV']?></span></td>
		  </tr>		
<?php		
				}
				//BLANCOS
				if($fila3["CCODI_AGRUPOL"]=='80'){
?>
     <tr>
        <td align="center" nowrap >&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos en Blanco</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_PROV']?></span></td>
        </tr>
<?php				
				}
				//NULOS
				if($fila3["CCODI_AGRUPOL"]=='81'){
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos Nulos</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_PROV']?></span></td>
        </tr>
<?php 
				}		
				//IMPUGNADOS
				if($fila3["CCODI_AGRUPOL"]=='82'){
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap class="borde_celda"><span class="arial_contenido_negrita">Votos Impugnados</span></td>
        <td align="center" nowrap class="borde_celda"><span class="arial_contenido"><?=$fila3['NVOTOS_PROV']?></span></td>
        </tr>
<?php				
				}
				//FIN
		}
	}
?>
      <tr>
        <td align="center" nowrap>&nbsp;</td>
        <td height="52" align="left" nowrap bgcolor="#CCCCCC" class="borde_celda"><span class="azul12 negrita">Total de votos emitidos</span></td>
        <td align="center" nowrap bgcolor="#CCCCCC" class="borde_celda"><span class="azul12 negrita"><?=($_ilegible_prov)?'':$_tot_votos_prov?></span></td>
        </tr>
</table>
	<script language="javascript">
	if(typeof document.all.txt_prov_dist != "undefined"){
		document.all.txt_prov_dist.value = <?=$_ele_hab_prov_dist?>;
	}
	</script>
<?php } 
	}
?>
<!------------------------------------>		
	  </td>
      <td width="1"></td>
      <td valign="top">&nbsp;
<!------------------------------------>
<?php 
//echo $_REQUEST['eleccion']."<---";
if($eleccion=='F'){
	//echo "consulta_det_ref<br>".$consulta_det_ref;
	$rs2 = consultar ($conexion,$consulta_det_ref);
	if($_cestado_proc_1_txt==''){
?> 
  <table width="80%" border="0" align="center" cellpadding="0" cellspacing="0" class="borde_tabla" style="z-index:2">
      <tr>
        <td colspan="2" align="left" nowrap><span class="arial_contenido_negrita">TOTAL DE ELECTORES HÁBILES:</span></td>
        <td width="75" align="left" nowrap><span class="arial_contenido">
          <input type="text" name="txt_ref" class="combo" readonly="yes" style="border: none; font-size:12px" size="8" align="absmiddle">
        </span></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td width="16%" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Consulta</span></td>
        <td width="16%" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Votos<br>SI</span></td>
        <td width="16%" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Votos<br>NO</span></td>
        <td width="16%" align="center" nowrap class="borde_celda" ><span class="azul12 negrita">Votos<br>Blancos</span></td>
        <td width="16%" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Votos<br>Nulos</span></td>
        <td width="16%" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Votos<br>Impugnados</span></td>
        <td width="16%" align="center" nowrap class="borde_celda"><span class="azul12 negrita">Total de<br>Votos</span></td>
		</tr>
<?php
	$_ilegible_ref = false;
	if ($fila2 = extraer($rs2)){
			$_tnomb_imagen_agrupol	=	"../../imagenes/logospp/".$fila2["SIMBOLO"];
			if(!file_exists($_tnomb_imagen_agrupol) )
			$_tnomb_imagen_agrupol	=	"../../imagenes/site/empty.gif";
			
			if($fila2['NVOTOS_REF']=='#')
			$_ilegible_ref = true;
			
			if($fila2['NVOTOS_REF']!='#')
			//$_tot_votos_ref = $_tot_votos_ref + $fila2['NVOTOS_REF'];
			$_tot_votos_ref = $fila2['NVOTOS_SI']+$fila2['NVOTOS_NO']+$fila2['NVOTOS_BL']+$fila2['NVOTOS_NL']+$fila2['NVOTOS_IM'];
    
			$_ele_hab_ref = $fila2['NELEC_HABIL'];
				
		//RUTINA PARA EL FONDO DE LAS CELDAS		
		$_fondo_ref = '';
	
		if($fila3['FONDO_CELDA_REF']!='S')
			$_fondo_ref = ' bgcolor="#CCCCCC" ';
		//FIN RUTINA			

		if(empty($_fila_uno_ref)){
		$_fila_uno_ref = true;			
?>
		  <tr height="52">			
			<td width="17%" nowrap class="borde_celda"><div align="center"><span class="arial 12 negrita">¿Aprueba el "Proyecto de Ley<br>Devolución de dinero del FONAVI<br>a los Trabajadores que<br>contribuyeron al mismo"?</span></div></td>
<td align="center" nowrap class="borde_celda" style="z-index:3">
            <span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_SI']?></span></td>
            <td align="center" nowrap class="borde_celda" style="z-index:3">
            <span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_NO']?></span></td>  
            <td align="center" nowrap class="borde_celda" style="z-index:3">
            <span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_BL']?></span></td>            
            <td align="center" nowrap class="borde_celda" style="z-index:3">
            <span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_NL']?></span></td>  
            <td align="center" nowrap class="borde_celda" style="z-index:3">
            <span class="arial_contenido" style="z-index:3 "><?=$fila2['NVOTOS_IM']?></span></td>  
            <td align="center" nowrap class="borde_celda" style="z-index:3">
            <span class="arial_contenido" style="z-index:3 "><?=($_ilegible_ref)?'':$_tot_votos_ref?></span></td>  
	      </tr>
<?php 	
		}
	}
?>
</table>
	<script language="javascript">
	if(typeof document.all.txt_ref != "undefined"){
		document.all.txt_ref.value = <?=$_ele_hab_ref?>;
	}
	</script>
<?php
}
}
?>
<!------------------------------------>		
	  </td>
	</tr>
</table>
<br>
<table class="borde_tabla" border="0" cellpadding="0" cellspacing="0" align="center">
 <tr>
  <td height="25" bgcolor="#CCCCCC" nowrap align="center" class="borde_celda"><span class="arial_contenido_negrita"><b>&nbsp;&nbsp;#&nbsp;&nbsp;</b></span></td>
  <td nowrap class="borde_celda"><span class="arial_contenido_negrita"><b>El valor consignado en el acta presenta ilegibilidad.</b></span></td>
 </tr>
</table>
</form>
</body>
<?php cerrar($conexion);?>
</html>
<?php $cache1->close();?>