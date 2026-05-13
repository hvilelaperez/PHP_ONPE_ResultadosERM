<?php
$consulta	=	"
SELECT   U.CCODI_ODPE, decode(ccodi_odpe,
                    'J14057','LIMA CENTRO',
                    'J14058','LIMA NORTE',
                    'J14059','LIMA OESTE',
                    'J14060','LIMA ESTE',
                    'J14061','LIMA SUR') AS DESC_ODPE,                 
         SUM (actas_votos_impugnados)+            
         SUM (actas_error_mat) +                       
         SUM (actas_sol_nulidad) +                      
         SUM (actas_ile_otras_obs) tot_actas_obs,                 
         SUM (total_mesas_habil) tot_mesas                             
    FROM (SELECT DISTINCT a.ccodi_ubigeo, actas_votos_impugnados,
                          actas_error_mat, actas_sol_nulidad,
                          actas_ile_otras_obs,
                          (total_mesas - mesa_fusionada) total_mesas_habil
                     FROM tab_resultados_provincia a
                    WHERE a.ccodi_ubigeo LIKE '1401%') D, CAT_UBIGEO U 
    WHERE D.CCODI_UBIGEO=U.CCODI_UBIGEO    
    GROUP BY U.CCODI_ODPE
    ORDER BY U.CCODI_ODPE";  


?>