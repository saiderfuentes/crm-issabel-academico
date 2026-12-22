# CRM académico integrado con Issabel PBX 5

Aplicación PHP para identificar a la persona que llama, consultar el historial y registrar la atención y las citas. El repositorio contiene una copia académica del CRM que desarrollé, con catálogos de ejemplo.

## Puesta en marcha en un entorno de pruebas

1. Usar un servidor web con PHP y la extensión pdo_mysql, y una instancia de MariaDB de pruebas.
2. Ejecutar crm_issabel_esquema.sql para crear el esquema vacío crm_issabel_demo. El script conserva las tablas, los índices y las relaciones de la implementación. El valor predeterminado de ciudad se sustituyó por un ejemplo.
3. Configurar CRM_DB_HOST, CRM_DB_NAME, CRM_DB_USER y CRM_DB_PASSWORD como variables de entorno en el servicio PHP. Usar un usuario de base de datos dedicado al esquema de pruebas.
4. Configurar CRM_USUARIOS_JSON como un objeto JSON indexado por nombre de usuario. Cada usuario requiere nombre, rol y password_hash. Generar el hash en el entorno de pruebas mediante password_hash de PHP.
5. Abrir login.php con una cuenta de pruebas configurada en el paso anterior. Usar únicamente datos ficticios para registrar y consultar atenciones.

api.php gestiona las operaciones de la aplicación. index.html contiene la pantalla principal y reporte_pacientes.php contiene el reporte. config.php consume la configuración del entorno.

El repositorio contiene el esquema, sin registros de pacientes, cuentas activas, respaldos ni contraseñas.
