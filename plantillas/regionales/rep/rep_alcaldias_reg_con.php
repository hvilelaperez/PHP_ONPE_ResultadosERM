<?php
//RESULTADOS REGIONALES TABLA1
/*$consulta1	=	"
SELECT tdesc_agrupol, ccodi_agrupol, ccodi_agrupol || '.gif' simbolo,count (ccodi_region)num
FROM (
SELECT tdesc_agrupol, ccodi_agrupol, ccodi_agrupol || '.gif' simbolo,
       nubic_agrupol, nvotos, ccodi_region, tot_validos, tot_emitidos,
       (SELECT   TO_CHAR (DECODE (SUM (total_mesas_habil),
                                  0, 0,
                                    100
                                  * SUM (tot_actas_computadas)
                                  / SUM (total_mesas_habil)
                                 ),
                          '999.999'
                         )
            FROM (SELECT DISTINCT a.ccodi_ubigeo, a.ccodi_region,
                                  (  actas_normales
                                   + actas_votos_impugnados
                                   + actas_conta_anuladas
                                   + actas_mesa_no_instaladas
                                  ) tot_actas_computadas,
                                  (total_mesas - mesa_fusionada
                                  ) total_mesas_habil
                             FROM tab_resultados_regionales a
                            WHERE a.ccodi_region = '')
        GROUP BY ccodi_region) porc_computadas,
       ROWNUM
  FROM (
  
  SELECT   x.tdesc_agrupol, r.ccodi_agrupol, r.nubic_agrupol,
                 SUM (r.nvotos) nvotos, r.ccodi_region,
                 (SELECT SUM (DECODE (ccodi_agrupol,
                                      80, 0,
                                      81, 0,
                                      82, 0,
                                      nvotos
                                     )
                             ) tot_validos
                    FROM tab_resultados_regionales
                   WHERE ccodi_region = r.ccodi_region) tot_validos,
                 (SELECT SUM (nvotos) tot_emitidos
                    FROM tab_resultados_regionales
                   WHERE ccodi_region = r.ccodi_region) tot_emitidos
            FROM tab_resultados_regionales r, cat_agrupol x
           WHERE r.ccodi_agrupol NOT IN (80, 81, 82)
             AND r.ccodi_region = ''
             AND r.ccodi_agrupol = x.ccodi_agrupol
        GROUP BY x.tdesc_agrupol,
                 r.ccodi_agrupol,
                 r.nubic_agrupol,
                 r.ccodi_region
        ORDER BY 4 DESC, 3
        
        
        )
 WHERE ROWNUM = 1
 )
 GROUP BY tdesc_agrupol, ccodi_agrupol";
 
 $consulta2="SELECT tdesc_agrupol, ccodi_agrupol, ccodi_agrupol || '.gif' simbolo,
         COUNT (ccodi_region) num
    FROM (SELECT tdesc_agrupol, ccodi_agrupol,
                 ccodi_agrupol || '.gif' simbolo, nubic_agrupol, nvotos,
                 ccodi_region, tot_validos, tot_emitidos,
                 (SELECT   TO_CHAR
                              (DECODE (SUM (total_mesas_habil),
                                       0, 0,
                                         100
                                       * SUM (tot_actas_computadas)
                                       / SUM (total_mesas_habil)
                                      ),
                               '999.999'
                              )
                      FROM (SELECT DISTINCT a.ccodi_ubigeo, a.ccodi_region,
                                            (  actas_normales
                                             + actas_votos_impugnados
                                             + actas_conta_anuladas
                                             + actas_mesa_no_instaladas
                                            ) tot_actas_computadas,
                                            (total_mesas - mesa_fusionada
                                            ) total_mesas_habil
                                       FROM TAB_RESULTADOS_CONSEJEROS a
                                      WHERE a.ccodi_region = '')
                  GROUP BY ccodi_region) porc_computadas,
                 ROWNUM
            FROM (SELECT   x.tdesc_agrupol, r.ccodi_agrupol, r.nubic_agrupol,
                           SUM (r.nvotos) nvotos, r.ccodi_region,
                           (SELECT SUM (DECODE (ccodi_agrupol,
                                                80, 0,
                                                81, 0,
                                                82, 0,
                                                nvotos
                                               )
                                       ) tot_validos
                              FROM TAB_RESULTADOS_CONSEJEROS
                             WHERE ccodi_region = r.ccodi_region) tot_validos,
                           (SELECT SUM (nvotos) tot_emitidos
                              FROM TAB_RESULTADOS_CONSEJEROS
                             WHERE ccodi_region = r.ccodi_region)
                                                                 tot_emitidos
                      FROM TAB_RESULTADOS_CONSEJEROS r, cat_agrupol x
                     WHERE r.ccodi_agrupol NOT IN (80, 81, 82)
                       AND r.ccodi_region = ''
                       AND r.ccodi_agrupol = x.ccodi_agrupol
                  GROUP BY x.tdesc_agrupol,
                           r.ccodi_agrupol,
                           r.nubic_agrupol,
                           r.ccodi_region
                  ORDER BY 4 DESC, 3)
           WHERE ROWNUM = 1)
GROUP BY tdesc_agrupol, ccodi_agrupol";*/

$consulta1="SELECT   tdesc_agrupol, ccodi_agrupol, ccodi_agrupol || '.gif' simbolo,
         COUNT (ccodi_ubigeo) num
    FROM (
       
    SELECT tdesc_agrupol, ccodi_agrupol,
                 ccodi_agrupol || '.gif' simbolo, nubic_agrupol, nvotos,
                 ccodi_ubigeo, tot_validos, tot_emitidos,
                 (SELECT   TO_CHAR
                              (DECODE (SUM (total_mesas_habil),
                                       0, 0,
                                         100
                                       * SUM (tot_actas_computadas)
                                       / SUM (total_mesas_habil)
                                      ),
                               '999.999'
                              )
                      FROM (SELECT DISTINCT a.ccodi_ubigeo,
                                            (  actas_normales
                                             + actas_votos_impugnados
                                             + actas_conta_anuladas
                                             + actas_mesa_no_instaladas
                                            ) tot_actas_computadas,
                                            (total_mesas - mesa_fusionada
                                            ) total_mesas_habil
                                       FROM TAB_RESULTADOS_PROVINCIA a
                                      )
                  GROUP BY ccodi_ubigeo) porc_computadas,
                 ROWNUM
            FROM (SELECT   x.tdesc_agrupol, r.ccodi_agrupol, r.nubic_agrupol,
                           SUM (r.nvotos) nvotos ,r.ccodi_ubigeo,
                           (SELECT SUM (DECODE (ccodi_agrupol,
                                                80, 0,
                                                81, 0,
                                                82, 0,
                                                nvotos
                                               )
                                       ) tot_validos
                              FROM TAB_RESULTADOS_PROVINCIA
                             WHERE ccodi_UBIGEO = r.CCODI_UBIGEO) tot_validos,
                           (SELECT SUM (nvotos) tot_emitidos
                              FROM TAB_RESULTADOS_PROVINCIA
                             WHERE ccodi_UBIGEO = r.ccodi_UBIGEO)
                                                                 tot_emitidos
                      FROM TAB_RESULTADOS_PROVINCIA r, cat_agrupol x
                     WHERE r.ccodi_agrupol NOT IN (80, 81, 82)
                      -- AND r.ccodi_region = ''
                       AND r.ccodi_agrupol = x.ccodi_agrupol
                  GROUP BY x.tdesc_agrupol,
                           r.ccodi_agrupol,
                           r.nubic_agrupol,
                           r.ccodi_ubigeo
                  ORDER BY 4 DESC, 3)
           WHERE ROWNUM = 1
                   
           
           )
GROUP BY tdesc_agrupol, ccodi_agrupol"

?>