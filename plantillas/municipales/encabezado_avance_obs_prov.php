<?php
//SACAMOS LA FECHA Y LA HORA DE LA CARGA Y EL PORCENTAJE DE ACTAS COMPUTADAS
/*if(!empty($_filtro1)){
$consulta	=	"SELECT 
					TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'DD/MM/YYYY') DIA,
					TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
					TO_CHAR(DECODE(TOT_MESAS_HABIL,0,0,100*TOT_ACTAS_COMPUTADAS/TOT_MESAS_HABIL),'999.999') PORC_CONT,
					TO_CHAR(DECODE(TOT_MESAS_HABIL,0,0,100*TOT_ACTAS_PROCESADAS/TOT_MESAS_HABIL),'999.999') PORC_PROC
					FROM (		
					SELECT  SUM(TOT_ACTAS_COMPUTADAS) TOT_ACTAS_COMPUTADAS,
							SUM(TOT_ACTAS_PROCESADAS) TOT_ACTAS_PROCESADAS,
							SUM(TOT_MESAS_HABIL2) TOT_MESAS_HABIL
					FROM (			 
						SELECT CCODI_UBIGEO,
							SUM(TOT_ACTAS_COMPUTADAS) TOT_ACTAS_COMPUTADAS,
							SUM(TOT_ACTAS_PROCESADAS) TOT_ACTAS_PROCESADAS,
							SUM(TOTAL_MESAS_HABIL) TOT_MESAS_HABIL2 FROM (	
						SELECT DISTINCT
						 CCODI_UBIGEO, ACTAS_PROCESADAS TOT_ACTAS_PROCESADAS, 
						 (ACTAS_NORMALES+ACTAS_VOTOS_IMPUGNADOS+ACTAS_CONTA_ANULADAS+ACTAS_MESA_NO_INSTALADAS)  TOT_ACTAS_COMPUTADAS,
						 (TOTAL_MESAS-MESA_FUSIONADA) TOTAL_MESAS_HABIL  
						FROM 
							 TAB_RESULTADOS_PROVINCIA
						WHERE 	 
						 CCODI_UBIGEO LIKE '".$_filtro1."%'	 
						) GROUP BY CCODI_UBIGEO	
					)		
						 )";
}else{*/
$consulta	=	"SELECT 
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'DD/MM/YYYY') DIA,
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
				(SELECT PORC_ACTAS_COMPUTADAS FROM TAB_RESUMEN_PROV) PORC_CONT,
				(SELECT PORC_ACTAS_PROCESADAS FROM TAB_RESUMEN_PROV) PORC_PROC
				FROM DUAL";
//}
$rs			=	consultar($conexion, $consulta);		
	if($fila	=	extraer($rs)){
		$_pactas_cont	=	$fila["PORC_CONT"];
		$_pactas_proc	=	$fila["PORC_PROC"];
		$_fecha			=	$fila["DIA"];
		$_hora			=	$fila["HORA"];
	}else{
		$_pactas_comp	=	"0";
		$_fecha			=	"--/--/----";
		$_hora			=	"--:--:--";
	}

?>
<table border="0" align="center">
<!--<tr>
 <td height="27"><div align="center" style="border:0px; font-weight: bold;"><font color="#1D539A" face="Arial, Helvetica, sans-serif" size="3">Al <?//=number_format($_pactas_proc,3,'.',',')?>% de actas procesadas</font></div></td>
</tr>
<tr>
 <td height="27"><div align="center" style="border:0px; font-weight: bold;"><font color="#1D539A" face="Arial, Helvetica, sans-serif" size="3">Actualizado al <?//=number_format($_pactas_cont,3,'.',',')?>% de actas contabilizadas el <?//=$_fecha?> a las <?//=$_hora?> horas </font></div></td>
</tr>-->
<tr>
 <td height="27"><div align="center" style="border:0px; font-weight: bold;"><font color="#1D539A" face="Arial, Helvetica, sans-serif" size="3">Actualizado el <?=$_fecha?> a las <?=$_hora?> horas </font></div></td>
</tr>
</table>
