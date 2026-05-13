<?php require("librerias/expira.onpe"); ?>
<?php require("librerias/funciones.onpe"); ?>
<html>
<head>
    <meta http-equiv="content-type" content="text/html;charset=iso-8859-1">
    <meta name="generator" content="ONPE">
    <title>ONPE Resultados</title>
    <script language="JavaScript">
    function imprimir()
    {
        parent.frames[2].focus();
        this.print();
    }
    function descargar()
    {
        alert('Puede descargar una de las consultas disponibles.\n\nPara eso, elija una opción del menú de la izquierda');
    }
    </script>
    <link href="css/default.css" rel="stylesheet" type="text/css">
</head>
<body bgcolor="white" >
<table border="0" cellpadding="0" cellspacing="0" align="center" width="100%">
<tr>
  <td width="100%" colspan="3"><br><br><div align="center"><img src="imagenes/site/principal2.gif"></div></td>
</tr>
</table>
   <table  align="center" width="60%">
    <tr>
      <td align="center" class="azul12">Elecciones Regionales </td>
      <td align="center" class="azul12">Elecciones Municipales</td>
      <td align="center" class="azul12">Referéndum</td>
    </tr>
    <tr>      
      <td align="center" width="30%"><b><a href="plantillas/regionales/rep_resumen_reg.php" class="ubi3" target="_self" <?=barra_estado()?> >Resumen Regional</a></b></td>
      <td align="center" width="30%"><b><a href="plantillas/municipales/rep_resumen_mun.php" class="ubi3" target="_self" <?=barra_estado()?> >Resumen Municipal</a></b></td>
      <td align="center" width="30%"><b><a href="plantillas/referendum/rep_resumen_ref_gen.php" class="ubi3" target="_self" <?=barra_estado()?> >Resumen</a></b></td>
    </tr>
    
	    <tr>
      <td colspan="3" align="right"><br><div align="center"><img src="imagenes/site/principal_recomienda2.gif"></div></td>
     </tr>
     <tr>
    <th height="36" align="center" valign="top" scope="row" colspan="3" style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 10px; color: #456995;">Copyright &copy; Oficina Nacional de Procesos Electorales - ONPE<br />
Jr. Washington 1894, Cercado de Lima &nbsp;|&nbsp;   Central: 417 - 0630 &nbsp;|&nbsp; Correo: informes@onpe.gob.pe <br />
Horario de Atenci&oacute;n: Lunes a Viernes de 08:30   - 16:30 h </th>
  </tr>
</table>
</body>
</html>