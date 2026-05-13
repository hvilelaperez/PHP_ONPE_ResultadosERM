<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

/*	ARCHIVO		:	config.onpe								*/
/*	DESCRIPCION	:	Archivo de configuracion de la web		*/
/*	AUTORES		:	Fernando Zapata Miranda					*/
/*	FECHA		:	04/08/2006								*/

//CADENA DE CONEXION DONDE SUS PARAMETROS CONFIGURABLES  SON: 
//PROTOCOL		<-- Protocolo usado  ejm: TCP
//HOST			<-- IP o Nombre del Servidor de BD oracle	ejm: 192.168.1.240 o srv-oracle	
//PORT			<-- Puerto de escucha del servicio	ejm: 6000		
//SERVICE_NAME	<-- Nombre del servicio	ejm: DBODPE

//Servidor 
//define("_HOSTDB","(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.80.33)(PORT = 1521)) ) (CONNECT_DATA = (SERVICE_NAME = admdb)))");

//Servidor Desarrollo
//define("_HOSTDB","(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.81.169)(PORT = 1521)) ) (CONNECT_DATA = (SERVICE_NAME = DBODPE)))");
define("_HOSTDB","(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = srv-web1)(PORT = 1976)) ) (CONNECT_DATA = (SERVICE_NAME = DBWEB)))");

//Servidor xxx 
//define("_HOSTDB","(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = srv-xxx)(PORT = 1521)) ) (CONNECT_DATA = (SERVICE_NAME = DBODPE)))");

//Servidor David 
//define("_HOSTDB","(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.83.35)(PORT = 1521)) ) (CONNECT_DATA = (SERVICE_NAME = DBODPE)))");

//Servidor Dilmer 
//define("_HOSTDB","(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = gsie-tmp-dpalomino)(PORT = 1521)) ) (CONNECT_DATA = (SERVICE_NAME = DBODPE)))");

//Servidor 2006
//define("_HOSTDB","(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.16.80.46)(PORT = 1521)) ) (CONNECT_DATA = (SERVICE_NAME = bdweb)))");

//USUARIO DEL SCHEMA DE LA BASE DE DATOS ORACLE
define("_USERDB","RESULTADOS_RMF");
//define("_USERDB","INTERNET_ERM2");

//CONTRASEÑA DEL USUARIO DE LA BASE DE DATOS ORACLE
define("_PASSDB",base64_decode("b25wM3AzcnU="));
//define("_PASSDB","INTERNET");

//ESTADO DE ACTAVACION LINK FLASH
define("_LINK_FLASH",FALSE);

//CONFIGURACION REGIONAL DE LA WEB
setlocale(LC_ALL,'spanish_peru');

//RUTA DE LAS IMAGENES LA CUAL PUEDE SER UNA UNIDAD DE RED o UNA UNIDAD DE DISCO DURO ejm: Z:/mi_folder_de_imagenes/
//define("_PATH_IMG","/var/www/html/pdfs/"); //LINUX
//define("_PATH_IMG","D:/IMAGENES/ERM2006/"); //windows
define("_PATH_IMG","C:/AppServ/www/ermf2010/actas/IMAGENES/"); //windows

//RUTA DE LAS IMAGENES LA CUAL PUEDE SER UNA UNIDAD DE RED o UNA UNIDAD DE DISCO DURO ejm: Z:/mi_folder_de_imagenes/
//define("_PATH_CACHE",getenv("DOCUMENT_ROOT").'D:/onpe/resultadoserm2006/cache_html/');
//echo _PATH_CACHE;

//TIEMPO MAXIMO DE EJECUCION
set_time_limit(0);

//CLASE DE CACHE 
class cache 
{ 
   
    var $cache_dir = _PATH_CACHE;//This is the directory where the cache files will be stored; 
    var $cache_time = 86400;//How much time will keep the cache files in seconds. 
    //86400 
    var $caching = false; 
    var $file = ''; 

    function cache() 
    { 
        //Constructor of the class 
        $this->file = $this->cache_dir . urlencode( $_SERVER['REQUEST_URI'] ); 
        if ( file_exists ( $this->file ) && ( fileatime ( $this->file ) + $this->cache_time ) > time() ) 
        { 
            //Grab the cache: 
            $handle = fopen( $this->file , "r"); 
            do {
                $data = fread($handle, 8192); 
                if (strlen($data) == 0) { 
                    break; 
                } 
                echo $data; 
            } while (true); 
            fclose($handle); 
            exit(); 
        } 
        else 
        { 
            //create cache : 
            $this->caching = true; 
            ob_start(); 
        } 
    } 
     
    function close() 
    { 
        //You should have this at the end of each page 
        if ( $this->caching ) 
        { 
            //You were caching the contents so display them, and write the cache file 
            $data = ob_get_clean(); 
            echo $data; 
           // $fp = fopen( $this->file , 'w' ); 
           // fwrite ( $fp , $data ); 
           // fclose ( $fp ); 
        } 
    } 
} 
?>
