# Reto 3.1 - Documentación con PHPDocumentor

##  Descripción

Este proyecto contiene la documentación completa del archivo `ejercicio_114.php`, un script PHP para el envío de correos electrónicos con múltiples adjuntos utilizando el protocolo MIME multipart/mixed.

La documentación ha sido generada siguiendo el estándar **PHPDoc** y utilizando **PHPDocumentor** para crear la documentación HTML.

## Estructura del Proyecto

```
reto 3.1/
├── ejercicio_114.php              # Script PHP documentado
├── docs/                           # Documentación HTML generada por PHPDocumentor
│   ├── index.html                  # Página principal de la documentación
│   ├── files/
│   │   └── ejercicio-114.html      # Documentación específica del archivo
│   └── resources/                  # Recursos CSS, JS e imágenes
├── documentacion_ejercicio_114.html # Documentación HTML alternativa (manual)
├── phpdoc.xml                      # Archivo de configuración de PHPDocumentor
├── phpdoc.dist.xml                 # Archivo de configuración alternativo
├── phpDocumentor.phar              # Ejecutable de PHPDocumentor
└── README.md                       # Este archivo
```

## Características del Script

El script `ejercicio_114.php` permite:

- Envío de correo HTML con formato estructurado
- Soporte para múltiples destinatarios (To, Cc, Bcc)
- Adjuntar múltiples archivos PDF
- Configuración de prioridad del mensaje
- Codificación Base64 para los adjuntos
- Protocolo MIME multipart/mixed

## Ver la Documentación

### Opción 1: Documentación generada por PHPDocumentor (Recomendada)

Abre el archivo `docs/index.html` en tu navegador para ver la documentación completa generada automáticamente por PHPDocumentor.

```bash
# En Windows
start docs/index.html

# En Linux/Mac
xdg-open docs/index.html
# o
open docs/index.html
```

### Opción 2: Documentación HTML manual

Abre el archivo `documentacion_ejercicio_114.html` en tu navegador para ver una versión alternativa de la documentación.

## Regenerar la Documentación

Si realizas cambios en `ejercicio_114.php` y quieres regenerar la documentación, ejecuta:

```bash
php phpDocumentor.phar -d . -f ejercicio_114.php -t docs --template clean
```

O usando el archivo de configuración:

```bash
php phpDocumentor.phar -c phpdoc.xml
```

## Estándar de Documentación

La documentación sigue el estándar **PHPDoc**, que incluye:

- **@package**: Paquete al que pertenece el código
- **@author**: Autor del código
- **@version**: Versión del código
- **@var**: Tipo y descripción de variables
- **@return**: Valor de retorno de funciones
- **@uses**: Referencias a funciones utilizadas

## Requisitos

- PHP 7.4 o superior
- PHPDocumentor 3.x (incluido como `phpDocumentor.phar`)

## Ejemplo de Uso

El script `ejercicio_114.php` está diseñado para enviar correos electrónicos con adjuntos. Para usarlo:

1. Asegúrate de tener configurado un servidor SMTP en tu entorno PHP
2. Coloca los archivos PDF a adjuntar en el mismo directorio
3. Ejecuta el script desde el navegador o línea de comandos

```php
// El script configura automáticamente:
// - Destinatarios principales
// - Remitente
// - Copias (Cc y Bcc)
// - Prioridad del mensaje
// - Adjuntos codificados en Base64
```

##  Variables Principales

- `$para`: Direcciones de correo de los destinatarios principales
- `$asunto`: Asunto del mensaje
- `$contenidoHTML`: Cuerpo del mensaje en formato HTML
- `$cabecera`: Cabeceras del correo (To, From, Cc, Bcc, MIME, etc.)
- `$limiteMIME`: Delimitador para las partes del mensaje multipart
- `$mensaje`: Cuerpo completo del mensaje con adjuntos
- `$fichero`, `$fichero2`: Rutas de los archivos PDF a adjuntar
- `$datos1`, `$datos2`: Contenido de los archivos codificados en Base64

## Notas Importantes

- La función `mail()` requiere que el servidor tenga configurado un servidor SMTP
- Los archivos adjuntos deben existir en la ruta especificada
- El tamaño máximo de los adjuntos puede estar limitado por la configuración del servidor
- Se recomienda validar la existencia de los archivos antes de intentar adjuntarlos
- Para producción, se recomienda usar librerías como PHPMailer o SwiftMailer

##  Prioridades del Mensaje

El campo `X-Priority` puede tener los siguientes valores:

- **1**: Prioridad más alta
- **2**: Alta
- **3**: Normal
- **4**: Baja
- **5**: Prioridad más baja

En este script se utiliza el valor **1** (prioridad más alta).

##  Autor

**JORGE ABELLAN SOLIS** - Desarrollo Web en Entorno Servidor

## Versión

**1.0** - Enero 2024

##  Licencia

Este proyecto es parte de los ejercicios de la asignatura DWES.

---

## 🔗 Enlaces Útiles

- [Documentación oficial de PHPDoc](https://docs.phpdoc.org/)
- [PHPDocumentor](https://www.phpdoc.org/)
- [Estándar PHPDoc](https://www.phpdoc.org/docs/latest/getting-started/your-first-set-of-documentation.html)

---

**Nota**: Esta documentación ha sido generada automáticamente usando PHPDocumentor siguiendo el estándar PHPDoc.

