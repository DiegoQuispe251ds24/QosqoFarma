# Pruebas del módulo Establecimientos (Guía 04)

Fecha: 08/12/2026 · Responsable: Diego Quispe

| Caso | Descripción | Resultado | Observación |
| :--- | :--- | :--- | :--- |
| CP01 | Listado por defecto (2 activos con `<x-estado>`) | OK | |
| CP02 | Filtros de estado (Inactivos: 1, Todos: 3) | OK | |
| CP03 | Combinación de nivel de atención + búsqueda agrupada | OK | |
| CP04 | Validación de campos obligatorios vacíos | OK | |
| CP05 | Validación de longitud máxima de código (15 chars) | OK | |
| CP06 | Validación de código RENAES duplicado al crear | OK | |
| CP07 | Validación `Rule::in` ante valor alterado en HTML | OK | |
| CP08 | Registro válido y conteo actualizado | OK | |
| CP09 | Edición sin falso duplicado de código propio | OK | |
| CP10 | Edición rechazada con código de otro registro | OK | |
| CP11 | Baja lógica (desactivación con conteo de lotes) | OK | |
| CP12 | Reactivación de establecimiento | OK | |
| CP13 | Respuesta 404 ante ID inexistente | OK | |
| CP14 | Verificación de rutas sin `DELETE` | OK | |