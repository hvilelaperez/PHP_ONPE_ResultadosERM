<?php
$consulta_reg="
SELECT 
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'YYYY/MM/DD') DIA,
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
	(SELECT PORC_ACTAS_COMPUTADAS FROM TAB_RESUMEN_REG) PORC
FROM DUAL
";
$consulta_cons="
SELECT 
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'YYYY/MM/DD') DIA,
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
	(SELECT PORC_ACTAS_COMPUTADAS FROM TAB_RESUMEN_CON) PORC
FROM DUAL
";
$consulta_prov="
SELECT 
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'YYYY/MM/DD') DIA,
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
	(SELECT PORC_ACTAS_COMPUTADAS FROM TAB_RESUMEN_PROV) PORC
FROM DUAL
";
$consulta_dist="
SELECT 
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'YYYY/MM/DD') DIA,
	TO_CHAR ((SELECT FFECH_PARAM FROM TAB_CATALOGO WHERE CNOM_PARAM='FECHA'),'HH24:MI:SS') HORA,
	(SELECT PORC_ACTAS_COMPUTADAS FROM TAB_RESUMEN_DIST) PORC
FROM DUAL
";


/*$consulta1="SELECT   z.ctipo_agrupol, z.tdesc_tipo, SUM (z.presidente) tot_pre,
         SUM (z.consejero) tot_con, SUM (z.provincial) tot_pro,
         SUM (z.distrital) tot_dis
    FROM (SELECT c.ctipo_agrupol, t.tdesc_tipo, f.ccodi_agrupol,
                 f.tdesc_agrupol, f.presidente, f.consejero, f.provincial,
                 f.distrital       
          FROM   (SELECT ccodi_agrupol, tdesc_agrupol, presidente, consejero,
                         provincial, distrital
                    FROM fuerzas_politicas) f
                 INNER JOIN
                 cat_agrupol c ON f.ccodi_agrupol = c.ccodi_agrupol
                 INNER JOIN cat_tipo_agrupol t
                 ON t.ctipo_agrupol = c.ctipo_agrupol
                 ) z
GROUP BY z.ctipo_agrupol, z.tdesc_tipo
";*/

/*$consulta2= "
SELECT  ROWNUM,
        C.CTIPO_AGRUPOL,
        T.TDESC_TIPO,
       F.CCODI_AGRUPOL,
       F.TDESC_AGRUPOL,
       F.PRESIDENTE,
       F.CONSEJERO,
       F.PROVINCIAL,
       F.DISTRITAL
   
FROM (
     SELECT 
     CCODI_AGRUPOL,
     TDESC_AGRUPOL,
     PRESIDENTE,
     CONSEJERO,
     PROVINCIAL,
     DISTRITAL
     FROM FUERZAS_POLITICAS
) F

INNER JOIN CAT_AGRUPOL C ON F.CCODI_AGRUPOL=C.CCODI_AGRUPOL 
INNER JOIN CAT_TIPO_AGRUPOL T ON T.CTIPO_AGRUPOL=C.CTIPO_AGRUPOL

";*/

$consulta1="SELECT M.CTIPO_AGRUPOL,M.TDESC_TIPO,M.TOT_PRE,M.TOT_CON,M.TOT_PRO,TOT_DIS,
TO_CHAR(DECODE(M.TOTAL_GENERAL_PRE,0,0,100*tot_pre/M.TOTAL_GENERAL_PRE),'999.999') PORC_PRE,
TO_CHAR(DECODE(M.TOTAL_GENERAL_CON,0,0,100*tot_con/M.TOTAL_GENERAL_CON),'999.999') PORC_CON,
TO_CHAR(DECODE(M.TOTAL_GENERAL_PRO,0,0,100*tot_pro/M.TOTAL_GENERAL_PRO),'999.999') PORC_PRO,
TO_CHAR(DECODE(M.TOTAL_GENERAL_DIS,0,0,100*tot_dis/M.TOTAL_GENERAL_DIS),'999.999') PORC_DIS
       
FROM 

(SELECT   z.ctipo_agrupol, Z.tdesc_tipo, SUM (z.presidente) tot_pre,
         SUM (z.consejero) tot_con, SUM (z.provincial) tot_pro,
         SUM (z.distrital) tot_dis,Z.TOTAL_GENERAL_PRE,Z.TOTAL_GENERAL_CON,
         Z.TOTAL_GENERAL_PRO,Z.TOTAL_GENERAL_DIS    
             
    FROM (SELECT 
    (SELECT SUM(PRESIDENTE) FROM FUERZAS_POLITICAS) TOTAL_GENERAL_PRE,
    (SELECT SUM(CONSEJERO) FROM FUERZAS_POLITICAS) TOTAL_GENERAL_CON,
    (SELECT SUM(PROVINCIAL) FROM FUERZAS_POLITICAS) TOTAL_GENERAL_PRO,
    (SELECT SUM(DISTRITAL) FROM FUERZAS_POLITICAS) TOTAL_GENERAL_DIS,
    
    (DECODE (c.ctipo_agrupol,
                          '03', '05',
                          '04', '05',
                          c.ctipo_agrupol
                         )
                 ) ctipo_agrupol,
                 c.ctipo_agrupol ctipo_agrupolv,
                 (DECODE (t.tdesc_tipo,
                            'NACIONAL', 'PARTIDOS POLITICOS',
                            'REGIONAL', 'MOVIMIENTOS REGIONALES',
                          'PROVINCIAL', 'INDEPENDIENTES',
                          'DISTRITAL', 'INDEPENDIENTES',
                          
                          t.tdesc_tipo
                         )
                 ) tdesc_tipo,
                 t.tdesc_tipo tdesc_tipov, f.ccodi_agrupol, f.tdesc_agrupol,
                 f.presidente, f.consejero, f.provincial, f.distrital
            FROM (SELECT ccodi_agrupol, tdesc_agrupol, presidente, consejero,
                         provincial, distrital
                    FROM fuerzas_politicas) f
                 INNER JOIN
                 cat_agrupol c ON f.ccodi_agrupol = c.ccodi_agrupol
                 INNER JOIN cat_tipo_agrupol t
                 ON t.ctipo_agrupol = c.ctipo_agrupol
                 ) z
GROUP BY z.ctipo_agrupol, Z.tdesc_tipo
)M


ORDER BY M.CTIPO_AGRUPOL
";


?>