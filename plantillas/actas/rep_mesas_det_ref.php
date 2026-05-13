<?php 
//echo "holitas ref"; exit();
//require ("../../librerias/expira.onpe"); 
$cnume_acta	=	$_REQUEST['cnume_acta'];
$eleccion	=	$_REQUEST['eleccion'];
$ambito	=	$_REQUEST['ambito'];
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

//echo $cnume_acta."---".$eleccion;
if ($cnume_acta==''){
	header('Location: ./rep_acta.php'); 
}
else {
	if(!cadena_valida($cnume_acta,3)){
	header('Location: ./index.htm'); 
	}
	else {
		$curl.="&cnume_acta=".$cnume_acta."&eleccion=".$eleccion;
		
		require ("rep/rep_mesas_det_ref_con.php");
		
		//echo "consulta1<br>".$consulta1;
		$rs = consultar ($conexion,$consulta1);
		$rs1 = consultar ($conexion,$consulta1);
	
	$num_filas = numFilas($rs);
		if($num_filas!=1){ 
		header('Location: ./rep_acta.php?cnume_acta='.$cnume_acta);
		}
		else {
			$_nrows = 0;
			if($eleccion=='1' || $eleccion=='2'){
				$_nrows = 2;
			}elseif($eleccion=='3'){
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
			$_cestado_proc_txt_ref	=	$fila1['OBS_REF'];//$fila1['ESTADO_REF'];

			$_cestado_acta_txt_ref	=	$fila1['ESTADO_NUM_REF'];
			if($fila1['NCVAS']<0){ $_ncvas = "#"; }else{ $_ncvas = $fila1['NCVAS']; } 

			$_ccent_computo			=	$fila1['CCENT_COMPU'];
		
			if($fila1['ESTADO_REF']!='')$_nrows++;
			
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
<div align="center">
  <iframe id="ifrmubigeo" src="../ubigeo_acta_det.php?pid=1<?=$curl?>" frameborder="0" width="700" height="80" scrolling="no"></iframe>
</div>
<p>
  <?php
//  INICIALIZAMOS LAS VARIABLES
	$_mostrar_img=false;
	$_path_imagen='';
//	SACAMOS EL CENTRO DE COMPUTO DEL ACTA Y ARMAMOS LA RUTA DEL PDF PARA VER SI EXISTE
	$_path_imagen_dir=_PATH_IMG."AC/".$_ccent_computo."/RMF";//DIRECTORIO PARA LAS IMAGENES
//	VERIFICAMOS SI EXISTE IMAGEN EN PDF PARA EL ACTA EN ESTA ELECCION
	echo "<!--".$_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.pdf-->';
	if(file_exists($_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.pdf')){
		$_mostrar_img = true;
		$acta_imagen_ruta = $_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.pdf';
		$_file_php = "acta_pdf.php";
	}else{
//  AHORA SI NO EXISTE INTENTAMOS GENERAR EL PDF DEL TIF SI ESTA DISPONIBLE LA IMAGEN EN TIF	
		if(file_exists($_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.TIF')){
			$_mostrar_img = true;
			$acta_imagen_ruta = $_path_imagen_dir."/ACRMF".$_ccent_computo.$_cnume_acta.$_cnume_copia.'.TIF';
			$_file_php = "genera_pdf.php";
		}else{
//	SI NO EXISTE NI EL PDF NI EL TIF NO MOSTRAMOS NADA		
			$_mostrar_img=false;
		}
	}
?>
  <table border="0" align="center">
  <tr>
    <td rowspan="<?=(12+$_nrows)?>" align="center" class="borde_celda" width="150" valign="middle">
	<?php 
	if($_mostrar_img){?>
	<div align="center">
		<img src="../../imagenes/site/acta.gif" border="0" width="148" height="210" style="cursor:hand" onClick="javascript:popUp('<?=$_file_php?>?dir=<?=base64_encode($acta_imagen_ruta)?>')"></div>
	    <?php }else{?>
	<div class="azul12 negrita" align="center">Imagen no Disponible</div>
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
    <td align="left" class="arial_contenido"><? if($ambito=="P"){?>Departamento:<? }else{?>Continente:<? }?></td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_t_desc_dep?></td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><? if($ambito=="P"){?>Provincia:<? }else{?>País:<? }?></td>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><?=$_t_desc_prov?></td>
  </tr>
  <tr>
    <td align="center" class="arial_contenido">&nbsp;</td>
    <td align="left" class="arial_contenido"><? if($ambito=="P"){?>Distrito:<? }else{?>Ciudad:<? }?></td>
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
  <tr>
	<td align="center" class="arial_contenido">&nbsp;</td>
	<td align="left" class="arial_contenido">Estado del acta (Referéndum): </td>
	<td align="center" class="arial_contenido">&nbsp;</td>
	<td align="left" class="arial_titulo" nowrap><?=$_cestado_proc_txt_ref?></td>
  </tr>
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
require ("rep/rep_mesas_det_ref_con.php");


	//echo $_REQUEST['eleccion']."<---";
	//echo "consulta2<br>".$consulta2;
	$rs2 = consultar ($conexion,$consulta2);
	//if($_cestado_proc_txt_ref!==''){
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
                <td width="17%" nowrap class="borde_celda"><div align="center"><span class="arial_contenido_negrita">¿Aprueba el "Proyecto de Ley<br>Devolución de dinero del FONAVI<br>a los Trabajadores que<br>contribuyeron al mismo"?</span></div></td>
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
	//}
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
<input type="hidden" name="cnume_acta" value="<?=$cnume_acta?>">
<input type="hidden" name="eleccion" value="">
<input type="hidden" name="ambito" value="<?=$ambito?>">
</form>
</body>
<?php cerrar($conexion);?>
</html>
<?php $cache1->close();?>