<?php
//SACAMOS LA FECHA Y LA HORA DE LA CARGA Y EL PORCENTAJE DE ACTAS COMPUTADAS


$consulta	=	"SELECT 
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'DD/MM/YYYY') DIA,
				TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA			
				FROM DUAL"
				;
$rs			=	consultar($conexion, $consulta);		
	if($fila	=	extraer($rs)){
		$_fecha			=	$fila["DIA"];
		$_hora			=	$fila["HORA"];
	}else{
		$_pactas_comp	=	"0";
		$_fecha			=	"--/--/----";
		$_hora			=	"--:--:--";
	}

?>
