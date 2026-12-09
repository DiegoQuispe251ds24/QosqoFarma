# Pruebas de autenticación y roles (Guía 05)

Fecha: 08/12/2026 · Responsable: Diego Quispe

| Caso | Descripción | Resultado | Observación |
| :--- | :--- | :--- | :--- |
| CP01 | Login exitoso como Administrador Central | OK | |
| CP02 | Rechazo de contraseña incorrecta conservando correo | OK | |
| CP03 | Mensaje genérico ante correo inexistente | OK | |
| CP04 | Validación de campos vacíos en `/login` | OK | |
| CP05 | Bloqueo `429 Too Many Requests` tras 6 intentos | OK | |
| CP06 | Redirección a `/login` e `intended()` hacia `/medicamentos` | OK | |
| CP07 | Redirección a `/` desde `/login` con sesión activa | OK | |
| CP08 | Invalidación de sesión y token CSRF al pulsar Salir | OK | |
| CP09 | Rol `QF` registra medicamentos correctamente | OK | |
| CP10 | Rol `QF` recibe `403` en `/establecimientos` y `/usuarios` | OK | |
| CP11 | Rol `QF` no visualiza botón `Eliminar` en medicamentos | OK | |
| CP12 | Rol `MEDICO` accede solo en lectura a medicamentos | OK | |
| CP13 | Rol `MEDICO` recibe `403` al acceder a `/medicamentos/create` | OK | |
| CP14 | Rol `ADMIN_CENTRAL` elimina medicamento sin lotes | OK | |
| CP15 | Validación de contraseña mínima (8 caracteres) en usuarios | OK | |
| CP16 | Creación de usuario y acceso según rol asignado | OK | |
| CP17 | Edición de usuario conservando contraseña actual | OK | |
| CP18 | Bloqueo de autocambio de rol y autoeliminación | OK | |
| CP19 | Verificación de `RolMiddleware` en `route:list -v` | OK | |


admin@qosqofarma.test, quimico@qosqofarma.test, medico@qosqofarma.test, contraseña password