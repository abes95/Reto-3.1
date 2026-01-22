<?php 
/**
 * Script para envío de correo electrónico con adjuntos múltiples
 * 
 * Este script permite enviar un correo electrónico en formato HTML
 * con múltiples archivos adjuntos utilizando la función mail() de PHP
 * y el protocolo MIME multipart/mixed.
 * 
 * Características:
 * - Envío de correo HTML con formato estructurado
 * - Soporte para múltiples destinatarios (To, Cc, Bcc)
 * - Adjuntar múltiples archivos PDF
 * - Configuración de prioridad del mensaje
 * - Codificación Base64 para los adjuntos
 * 
 * @package Ejercicios
 * @author Jorge Abellan
 * @version 1.0
 * @since 06/01/2026
 * @copyright 2026
 */

$para = 'estudiantesDAW@igformacion.com,estudiantesDAM@igformacion.com'; 

/**
 * Asunto del mensaje de correo electrónico
 * 
 * @var string
 */
$asunto = 'Nueva actividad.'; 

/**
 * Contenido HTML del mensaje de correo
 * 
 * Cuerpo del mensaje en formato HTML que se enviará en el correo.
 * 
 * @var string
 */
$contenidoHTML = ' 
<html> 
<body> 
<h1>Nueva actividad</h1> 
<p>En el fichero adjunto está la nueva actividad</p> 
<p>Un saludo,</p> 
<p>Javier Miras</p>  
</body> 
</html> 
'; 

/**
 * Cabeceras del correo electrónico
 * 
 * Contiene todas las cabeceras necesarias para el envío del correo,
 * incluyendo destinatarios, remitente, copias y configuración MIME.
 * 
 * @var string
 */
$cabecera = 'To: Estudiantes DAW <estudiantesDAW@igformacion.com>,' . 
            'Estudiantes DAM <estudiantesDAM@igformacion.com>,' . 
            'FP IG <formacionprofesional@igforamcion.com>' . "\r\n"; 
 
/**
 * Remitente del mensaje
 * 
 * Dirección de correo y nombre del remitente del mensaje.
 */
$cabecera .= 'From: Javier Miras <ajmiras@igformacion.com>' . "\r\n"; 
 
/**
 * Direcciones que reciben copia del mensaje (Cc)
 * 
 * Los destinatarios en copia serán visibles para todos los receptores.
 */
$cabecera .= 'Cc: administracion@igformacion.com' . "\r\n"; 
 
/**
 * Direcciones que reciben copia oculta del mensaje (Bcc)
 * 
 * Los destinatarios en copia oculta no serán visibles para otros receptores.
 */
$cabecera .= 'Bcc: jefeestudios@igformacion.com' . "\r\n"; 
 
/**
 * Prioridad del mensaje
 * 
 * Establece la prioridad del correo:
 * - 1: Prioridad más alta
 * - 2: Alta
 * - 3: Normal
 * - 4: Baja
 * - 5: Prioridad más baja
 */
$cabecera .= 'X-Priority:1' . "\r\n"; 
 
/**
 * Límite MIME para separar las partes del mensaje multipart
 * 
 * Cadena única generada mediante MD5 que actúa como delimitador
 * para separar las diferentes partes del mensaje MIME (HTML y adjuntos).
 * 
 * @var string
 */
$limiteMIME = '==Limite_Multiparte_x'. md5(time()) . 'x'; 
 
/**
 * Configuración MIME para mensaje multipart
 * 
 * Establece la versión MIME y el tipo de contenido multipart/mixed
 * necesario para enviar mensajes con adjuntos.
 */
$cabecera .= 'MIME-Version: 1.0' . "\r\n"; 
$cabecera .= 'Content-Type: multipart/mixed; boundary="' . $limiteMIME . '"' . "\r\n";  
 
/**
 * Cuerpo del mensaje de correo
 * 
 * Contiene el mensaje completo incluyendo el contenido HTML y los adjuntos
 * codificados en Base64, siguiendo el formato MIME multipart/mixed.
 * 
 * @var string
 */
$mensaje  = '--' . $limiteMIME . "\r\n"; 
$mensaje .= 'Content-Type: text/html; charset="UTF-8"' . "\r\n"; 
$mensaje .= 'Content-Transfer-Encoding: 8bit' . "\r\n\n"; 
$mensaje .= $contenidoHTML . "\r\n"; 
 
/**
 * Primer archivo a adjuntar
 * 
 * Ruta del primer archivo PDF que se adjuntará al correo.
 * 
 * @var string
 */
$fichero = 'actividad.pdf'; 

/**
 * Lectura y codificación del primer archivo adjunto
 * 
 * Abre el archivo en modo binario, lee su contenido completo,
 * lo codifica en Base64 y lo divide en líneas de 76 caracteres
 * para cumplir con el estándar MIME.
 * 
 * @var string|false Contenido del archivo codificado en Base64 o false en caso de error
 */
$fp      = @fopen($fichero,"rb"); 
$datos1   = @fread($fp, filesize($fichero)); 
@fclose($fp); 
$datos1   = chunk_split(base64_encode($datos1)); 

/**
 * Segundo archivo a adjuntar
 * 
 * Ruta del segundo archivo PDF que se adjuntará al correo.
 * 
 * @var string
 */
$fichero2 = 'actividad2.pdf'; 

/**
 * Lectura y codificación del segundo archivo adjunto
 * 
 * Abre el segundo archivo en modo binario, lee su contenido completo,
 * lo codifica en Base64 y lo divide en líneas de 76 caracteres.
 * 
 * @var string|false Contenido del archivo codificado en Base64 o false en caso de error
 */
$fp2     = @fopen($fichero2,"rb"); 
$datos2   = @fread($fp2, filesize($fichero2)); 
@fclose($fp2); 
$datos2   = chunk_split(base64_encode($datos2)); 

 
/**
 * Construcción de la parte MIME para el primer adjunto
 * 
 * Añade al mensaje la sección MIME correspondiente al primer archivo adjunto,
 * incluyendo sus metadatos (tipo, nombre, tamaño) y el contenido codificado.
 */
$mensaje .= '--' . $limiteMIME. "\r\n"; 
$mensaje .= 'Content-Type: application/octet-stream;' . 
            ' name=' . basename($fichero) . "\r\n"; 
$mensaje .= 'Content-Description: ' . basename($fichero) . "\r\n"; 
$mensaje .= 'Content-Disposition: attachment;' . "\r\n"; 
$mensaje .= 'filename="' . basename($fichero) . '";' . 
            ' size=' . filesize($fichero). ';' . "\r\n"; 
$mensaje .= 'Content-Transfer-Encoding: base64;' . "\r\n"; 
$mensaje .= $datos1 . "\r\n"; 

/**
 * Construcción de la parte MIME para el segundo adjunto
 * 
 * Añade al mensaje la sección MIME correspondiente al segundo archivo adjunto,
 * incluyendo sus metadatos (tipo, nombre, tamaño) y el contenido codificado.
 */
$mensaje .= '--' . $limiteMIME. "\r\n"; 
$mensaje .= 'Content-Type: application/octet-stream;' . 
            ' name=' . basename($fichero2) . "\r\n"; 
$mensaje .= 'Content-Description: ' . basename($fichero2) . "\r\n"; 
$mensaje .= 'Content-Disposition: attachment;' . "\r\n"; 
$mensaje .= 'filename="' . basename($fichero2) . '";' . 
            ' size=' . filesize($fichero2). ';' . "\r\n"; 
$mensaje .= 'Content-Transfer-Encoding: base64;' . "\r\n"; 
$mensaje .= $datos2 . "\r\n"; 

/**
 * Cierre del mensaje MIME
 * 
 * Añade el delimitador final que indica el fin del mensaje multipart.
 */
$mensaje .= '--' . $limiteMIME .'--'; 
 
/**
 * Envío del correo electrónico
 * 
 * Utiliza la función mail() de PHP para enviar el correo con todos
 * los adjuntos y configuración establecida.
 * 
 * @return bool true si el mensaje se envió correctamente, false en caso contrario
 * 
 * @uses mail() Función nativa de PHP para envío de correos
 */
if (mail($para, $asunto, $mensaje, $cabecera) == true) 
    echo 'Mensaje enviado correctamente.'; 
else 
    echo 'Error al enviar el mensaje.'; 
?>