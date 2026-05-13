<?php
//SACAMOS LA FECHA Y LA HORA DE LA CARGA Y EL PORCENTAJE DE ACTAS COMPUTADAS
/*switch($_filtro2){
case 1  : $_tabla = 'TAB_RESUMEN_REG';break;
case 2  : $_tabla = 'TAB_RESUMEN_PROV';break;
case 3  : $_tabla = 'TAB_RESUMEN_DIST';break;
default : $_tabla = 'TAB_RESUMEN_REG';break;
}*/

switch($_filtro2){
case 1  : $_tabla = 'TAB_RESUMEN_REG';break;
case 2  : $_tabla = 'TAB_RESUMEN_CON';break;
case 3  : $_tabla = 'TAB_RESUMEN_PROV';break;
case 4  : $_tabla = 'TAB_RESUMEN_DIST';break;
default : $_tabla = 'TAB_RESUMEN_REG';break;
}


if($_filtro2!=5){
$consulta	=	"SELECT 
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'DD/MM/YYYY') DIA,
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
				(SELECT PORC_ACTAS_COMPUTADAS FROM ".$_tabla.") PORC_CONT,
				(SELECT PORC_ACTAS_PROCESADAS FROM ".$_tabla.") PORC_PROC
				FROM DUAL";
}else{
$consulta	=	"SELECT 
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'DD/MM/YYYY') DIA,
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
       			(SELECT TO_CHAR (DECODE (P.TOT_MESAS_HABIL+E.TOT_MESAS_HABIL, 0, 0, 
                100 * (P.TOT_ACTAS_COMPUTADAS+E.TOT_ACTAS_COMPUTADAS) / (P.TOT_MESAS_HABIL+E.TOT_MESAS_HABIL)), '999.999') 
        FROM TAB_RESUMEN_REF P, TAB_RESUMEN_REF_EXT E) PORC_CONT,
		(SELECT TO_CHAR (DECODE (P.TOT_MESAS_HABIL+E.TOT_MESAS_HABIL, 0, 0, 
                100 * (P.TOT_ACTAS_PROCESADAS+E.TOT_ACTAS_PROCESADAS) / (P.TOT_MESAS_HABIL+E.TOT_MESAS_HABIL)), '999.999') 
        FROM TAB_RESUMEN_REF P, TAB_RESUMEN_REF_EXT E) PORC_PROC		
  FROM DUAL";
}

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
<tr>
 <td height="27"><div align="center" style="border:0px; font-weight: bold;"><font color="#1D539A" face="Arial, Helvetica, sans-serif" size="3">Actualizado al <?=number_format($_pactas_cont,3,'.',',')?>% de actas contabilizadas el <?=$_fecha?> a las <?=$_hora?> horas </font></div></td>
</tr>
</table>
