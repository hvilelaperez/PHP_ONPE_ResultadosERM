<?php require("librerias/funciones.onpe");?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script language="javascript">
function func_print(){
	if (typeof parent['contexto'] != "undefined"){
		parent['contexto'].focus();
		parent['contexto'].print();
	}else{
		window.location.href = 'index.onpe'
	}	
}

function func_left(){
	history.back();
}

function func_right(){
	history.forward();
}

function func_home(){
	if (typeof parent['contexto'] != "undefined"){
		parent['contexto'].location.href = 'index_principal_nointro.php';
	}else{
		window.location.href = 'index.onpe'
	}	
}

function clic(puntero1,n){
	var i=0;
	var puntero2;
	var disp='';
	/*while(puntero1.nextSibling.nodeType==3){
		puntero1=puntero1.nextSibling;
	}*/	
	//alert(disp);
	puntero2=puntero1;
	puntero2=puntero2.nextSibling;
	while(puntero2.nodeType==3){
			puntero2=puntero2.nextSibling;
	}
	cont_td=0;
	j=0;
	while(cont_td<2){
		if(puntero2.childNodes[j].nodeType==1) cont_td=cont_td+1;
		j=j+1;			
	}
	if(puntero2.childNodes[j-1].style.display=='none') disp='block'; else disp='none';
	while(i<n){		
		//alert('nodeType: '+puntero2.childNodes[1].nodeType+' disp:'+disp);
		//puntero2.childNodes[1].style.display=disp;
		//puntero2.style.display=disp;
		/*cont_td=0;
		j=0;
		while(cont_td<2){
			if(puntero2.childNodes[j].nodeType==1) cont_td=cont_td+1;
			j=j+1;			
		}*/
		puntero2.childNodes[j-1].style.display=disp;
		/*for(j=0; j<puntero2.childNodes.length; j++){
			alert(puntero2.childNodes[j].nodeName);
		}*/
		i=i+1;
		puntero2=puntero2.nextSibling;
		while(puntero2.nodeType==3){
			puntero2=puntero2.nextSibling;
		}
	}
}
</script>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.menu {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 12px;
}
a.menulink:link        { font-family: Arial; font-size: 12px; color: #FFFFFF; text-decoration: none; }
a.menulink:visited    { font-family: Arial; font-size: 12px; color: #FFFFFF; text-decoration: none; }
a.menulink:hover        { font-family: Arial; font-size: 12px; color: #FFFF00; text-decoration: none; }
-->
</style>
</head>
<body bottommargin="0" topmargin="0" leftmargin="0" rightmargin="0" bgcolor="#1D539A">
<span class="style1"></span>
<table cellpadding="0" cellspacing="0" width="33%" border="0">
<tr align="center">
	<td>&nbsp;</td>
	<td width="150" bgcolor="#1D539A" align="center">
	  <div align="center"><a href="http://www.onpe.gob.pe" target="_blank"><img src="imagenes/site/pic_1a.gif" border="0" width="150" height="92" align="absmiddle"></a></div></td>
</tr>
<tr>
  <td style="height:8px"></td>
  <td></td>
</tr><tr>
  <td height="5"></td>
  <td align="center">
<!---------------->
	<table width="65%">
	 <tr>
	  <td align="center"><img src="imagenes/site/home.gif" alt="Página Principal" width="18" height="12" align="absmiddle" style="cursor:hand" onClick="javascript:func_home()"></td>
	  <td align="center"><img src="imagenes/site/izgif.gif" align="absmiddle" onClick="javascript:func_left()" style="cursor:hand" alt="Atrás"></td>
  	  <td align="center"><img src="imagenes/site/dergif.gif" align="absmiddle" onClick="javascript:func_right()" style="cursor:hand" alt="Adelante"></td>
  	  <td align="center"><img src="imagenes/site/print.gif" align="absmiddle" onClick="javascript:func_print()" style="cursor:hand" alt="Imprimir"></td>
	 </tr>
	</table>  	
<!---------------->
  </td>
</tr>
<tr>
  <td style="height:5px"></td>
  <td></td>
</tr>
<tr onClick="clic(this,1)">
    <td bgcolor="#FF0000"><div align="center"><img src="imagenes/site/circulo.gif"></div></td>
    <td style="cursor:pointer"><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp; GENERAL</font></span></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/general/rep_resumen_gen.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen General</a></td>    
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td>&nbsp;</td>
</tr>
<tr onClick="clic(this,10)">
    <td bgcolor="#FF0000"><div align="center"><img src="imagenes/site/circulo.gif"></div></td>
    <td style="cursor:pointer"><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp; REGIONALES</font></span></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_resumen_reg.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen Regional</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_resumen_reg_pres.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen Pres. y Vic.</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_resumen_reg_cons.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen Cons. Reg</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_resultados_reg_pres.php" class="menulink" target="contexto" <?=barra_estado()?> >Resultados en votos<br>&nbsp;&nbsp;&nbsp;&nbsp;Pres. y Vicep.</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_resultados_reg_cons.php" class="menulink" target="contexto" <?=barra_estado()?> > Resultados en Votos<br>&nbsp;&nbsp;&nbsp;&nbsp;Cons. Regional</a></td>
</tr>
<!--<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_agrupol_reg_pres.php" class="menulink" target="contexto" <?=barra_estado()?> > Resultados Pres. y<br>&nbsp;&nbsp;&nbsp;&nbsp;Vicep. por Región</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_agrupol_reg_cons.php" class="menulink" target="contexto" <?=barra_estado()?> >Resultados Cons.<br>&nbsp;&nbsp;&nbsp;&nbsp;Regional por Región</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_fuerzas_gen_reg.php" class="menulink" target="contexto" <?=barra_estado()?> > Autoridades Reg. x Org.</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_segunda_vuelta.php" class="menulink" target="contexto" <?=barra_estado()?> >Reg. para 2da vuelta</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/regionales/rep_cifra_reg.php" class="menulink" target="contexto" <?=barra_estado()?> > Cifra repartidora </a></td>
</tr>-->
<tr>
    <td bgcolor="#FF0000"></td>
    <td>&nbsp;</td>
</tr>
<tr onClick="clic(this,7)">
    <td bgcolor="#FF0000"><div align="center"><img src="imagenes/site/circulo.gif"></div></td>
    <td style="cursor:pointer"><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp;  MUNICIPALES</font></span></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/municipales/rep_resumen_mun.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen Municipal</a></td>
</tr><tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/municipales/rep_resumen_prov_mun.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen Provincial</a> </td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/municipales/rep_resumen_dist_mun.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen Distrital</a> </td>
</tr>
<tr>
	<td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/municipales/rep_resultados_prov_mun.php" class="menulink" target="contexto" <?=barra_estado()?> > Resultados en<br>&nbsp;&nbsp;&nbsp;&nbsp;votos Provincial</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/municipales/rep_resultados_dist_mun.php" class="menulink" target="contexto" <?=barra_estado()?> > Resultados en<br>&nbsp;&nbsp;&nbsp;&nbsp;votos Distrital</a></td>
</tr>
<!--<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/municipales/rep_fuerzas_gen_mun.php" class="menulink" target="contexto" <?=barra_estado()?> > Alcald&iacute;as x Organizaci&oacute;n</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/municipales/rep_cifra_mun.php" class="menulink" target="contexto" <?=barra_estado()?> > Cifra repartidora </a></td>
</tr>-->
<tr>
    <td bgcolor="#FF0000"></td>
    <td>&nbsp;</td>
</tr>
<tr onClick="clic(this,2)">
    <td bgcolor="#FF0000"><div align="center"><img src="imagenes/site/circulo.gif"></div></td>
    <td style="cursor:pointer"><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp;  REFERÉNDUM</font></span></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/referendum/rep_resumen_ref_gen.php" class="menulink" target="contexto" <?=barra_estado()?> >Resumen Refer&eacute;ndum</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/referendum/rep_resultados_ref.php" class="menulink" target="contexto" <?=barra_estado()?> > Resultados en votos</a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td>&nbsp;</td>
</tr>
<tr onClick="clic(this,2)">
    <td bgcolor="#FF0000"><div align="center"><img src="imagenes/site/circulo.gif"></div></td>
    <td style="cursor:pointer"><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp;  ACTAS</font></span></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/actas/rep_acta.php" class="menulink" target="contexto" <?=barra_estado()?> >Detalle del Acta </a> </td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/actas/rep_avance_gen.php?eleccion=1"  class="menulink" target="contexto" <?=barra_estado()?> >Avance de Actas <br>&nbsp;&nbsp;&nbsp;&nbsp;Procesadas </a></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td>&nbsp;</td>
</tr>
<tr onClick="clic(this,1)">
    <td bgcolor="#FF0000"><img src="imagenes/site/circulo.gif"></td>
    <td style="cursor:pointer"><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp; INDICADORES</font></span></td>
</tr>
<tr>
    <td bgcolor="#FF0000"></td>
    <td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/general/rep_part_total_gen.php" class="menulink" target="contexto" <?=barra_estado()?> >Participaci&oacute;n</a></td>
</tr>
<tr>
	<td bgcolor="#FF0000"></td>
	<td style="display:none"><img src="imagenes/site/circulo.gif"> <a href="plantillas/general/rep_fuerzas_gen.onpe" class="menulink" target="contexto" <?//=barra_estado()?> >Fuerzas Políticas</a></td>
</tr>
	
<tr>
    <td height="60"></td>
    <td>&nbsp;</td>
</tr>
<!--<tr>
	<td><img src="imagenes/site/circulo.gif"></td>
	<td><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp; <a href="flujoactas.php" class="menulink" target="contexto">Flujo de Actas en el<br /> &nbsp;&nbsp;&nbsp; Centro de Cómputo</a></font></span></td>
</tr>
<tr>
    <td height="10"></td>
    <td>&nbsp;</td>
</tr>
<tr>
	<td><img src="imagenes/site/circulo.gif"></td>
	<td><span class="menu"><font color="#FFFFFF">&nbsp;&nbsp;&nbsp; <a href="observaciones.php" class="menulink" target="contexto">Detalle de las <br />&nbsp;&nbsp;&nbsp; Observaciones <br />&nbsp;&nbsp;&nbsp; en las Actas </a></font></span></td>
</tr>
<tr>
    <td height="18"></td>
    <td>&nbsp;</td>
</tr>-->
</table>
</body>
</html>