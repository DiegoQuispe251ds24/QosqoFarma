# Pruebas unitarias del módulo Medicamentos (Guía 03)

Fecha: 03/12/2026 · Responsable: Diego Quispe

| Caso | Descripción | Resultado | Observación |
| :--- | :--- | :--- | :--- |
| CP01 | Listado paginado (10 de 30) | OK | |
| CP02 | Búsqueda exacta por código DIGEMID | OK | |
| CP03 | Búsqueda parcial insensible a mayúsculas (`ilike`) | OK | |
| CP04 | Persistencia de `?buscar=` en paginación | OK | |
| CP05 | Validación de campos obligatorios vacíos | OK | |
| CP06 | Validación de longitud máxima (20 chars) | OK | |
| CP07 | Validación de código DIGEMID duplicado al crear | OK | |
| CP08 | Registro con nombre comercial nulo | OK | |
| CP09 | Registro booleano `requiere_receta` | OK | |
| CP10 | Registro válido y redirección a ficha | OK | |
| CP11 | Edición manteniendo el mismo código DIGEMID | OK | |
| CP12 | Edición con código DIGEMID de otro registro | OK | |
| CP13 | Bloqueo de eliminación con inventario asociado | OK | |
| CP14 | Eliminación exitosa sin inventario asociado | OK | |
| CP15 | Respuesta 404 ante ID inexistente | OK | |