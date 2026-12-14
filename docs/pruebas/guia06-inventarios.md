# Guía 06 · Pruebas del Módulo de Inventarios y Semáforo

## 1. Alcance y requerimientos cubiertos

* **RF10:** Registro de nuevos lotes en inventario (establecimiento, medicamento, código de lote, fecha de vencimiento, stock inicial y precio unitario).
* **RF11:** Validación de unicidad de lote por establecimiento y medicamento.
* **RF12:** Consulta de listado paginado, visualización de ficha de detalle y edición de lotes.
* **RF13:** Búsqueda por código de lote o nombre genérico de medicamento y filtros por establecimiento, estado y tipo de alerta.
* **RF14:** Cambio de estado de lotes según transiciones permitidas.
* **RF15:** Semáforo de vencimientos (vencidos, por vencer en $\le 30$ días y vigentes $> 30$ días).
* **RF16:** Detección y listado de lotes activos con stock crítico.

## 2. Reglas de negocio y seguridad verificadas

* **RN02 (Lote único por IPRESS y medicamento):** No se permite registrar ni editar un código de lote repetido (insensible a mayúsculas/minúsculas) para el mismo establecimiento y medicamento.
* **RN03 (Vencimiento futuro):** La fecha de vencimiento ingresada debe ser estrictamente posterior a la fecha actual (`America/Lima`).
* **RN04 (Establecimientos activos y alcance por rol):** Solo establecimientos activos reciben lotes; el rol `QF` queda restringido a su establecimiento asignado.
* **RN05 (Transiciones de estado):** Solo se permiten transiciones válidas según el estado actual; al pasar a `agotado`, el stock pasa automáticamente a `0`.
* **RN06 (Inmutabilidad en estados terminales):** Los lotes en estado `agotado` o `retirado` no admiten edición ni nuevos cambios de estado.

---

## 3. Usuarios de prueba

| Rol | Correo | Acceso esperado en Inventarios y Semáforo |
| :--- | :--- | :--- |
| `ADMIN_CENTRAL` | `admin@qosqofarma.test` | Lectura y escritura global en todos los establecimientos activos; filtros por IPRESS habilitados. |
| `QF` | `qf@qosqofarma.test` | Lectura y escritura únicamente en su establecimiento asignado; sin selector de establecimiento. |
| `MEDICO` | `medico@qosqofarma.test` | Solo lectura en su establecimiento asignado (`/inventarios`, `/inventarios/{id}`, `/semaforo`). |

---

## 4. Casos de prueba funcionales

### CP-01 · Listado, búsqueda y filtros (`RF12`, `RF13`)
* **Precondición:** Sesión iniciada como `ADMIN_CENTRAL` con lotes registrados en distintos establecimientos.
* **Pasos:**
  1. Ingresar a `/inventarios`.
  2. Filtrar por establecimiento, estado (`disponible`, `cuarentena`, `vencido`, etc.) y alerta (`por_vencer`, `vencidos`, `critico`).
  3. Buscar por prefijo de código de lote (ej. `LOT-`) y por nombre genérico de medicamento.
* **Resultado esperado:** La tabla muestra únicamente los registros que cumplen los criterios combinados y conserva los parámetros en la paginación.

### CP-02 · Validaciones de registro y establecimientos activos (`RF10`, `RN03`, `RN04`)
* **Precondición:** Sesión iniciada como `ADMIN_CENTRAL` en `/inventarios/create`.
* **Pasos:**
  1. Enviar el formulario vacío.
  2. Completar campos válidos pero seleccionar una fecha de vencimiento igual o anterior a hoy.
  3. Verificar que establecimientos inactivos no figuren en el desplegable e intentar enviar su ID manipulando el DOM.
* **Resultado esperado:**
  1. Muestra los 6 mensajes de validación requeridos en español.
  2. Rechaza la fecha con el mensaje de vencimiento posterior a hoy (`RN03`).
  3. Rechaza el establecimiento inactivo (`RN04`).

### CP-03 · Registro válido y rechazo de lotes duplicados (`RF10`, `RF11`, `RN02`)
* **Precondición:** Sesión iniciada como `ADMIN_CENTRAL` o `QF`.
* **Pasos:**
  1. Registrar el lote `LOT-PRUEBA-01` para un establecimiento activo y un medicamento con fecha futura, stock `50` y precio `2.50`.
  2. Intentar registrar nuevamente `lot-prueba-01` (en minúsculas) en el **mismo** establecimiento y **mismo** medicamento.
  3. Registrar `LOT-PRUEBA-01` en el **mismo** establecimiento pero con **otro** medicamento.
* **Resultado esperado:**
  1. El primer registro guarda con estado inicial `disponible` y redirige a su ficha.
  2. El segundo intento es rechazado bajo el campo `lote` por duplicidad (`RN02`).
  3. El tercer registro se guarda correctamente.

### CP-04 · Ficha, edición y ciclo de vida del lote (`RF12`, `RF14`, `RN05`, `RN06`)
* **Precondición:** Lote activo (`disponible`) abierto en `/inventarios/{id}`.
* **Pasos:**
  1. Hacer clic en **Editar lote**, cambiar el stock a `80` y guardar.
  2. Cambiar el estado a `cuarentena` y luego devolverlo a `disponible`.
  3. Cambiar el estado a `agotado` (o `retirado`).
  4. Intentar ingresar manualmente a `/inventarios/{id}/edit`.
* **Resultado esperado:**
  1. Actualiza el stock y confirma en la ficha.
  2. Permite la transición ida y vuelta entre `disponible` y `cuarentena` (`RN05`).
  3. Al pasar a `agotado`, el stock se fija en `0`; en `agotado` o `retirado` desaparecen los controles de edición y cambio de estado (`RN06`).
  4. El acceso directo a `/edit` devuelve `403 Forbidden`.

### CP-05 · Semáforo de vencimientos y stock crítico (`RF15`, `RF16`)
* **Precondición:** Existencia de lotes vencidos, por vencer ($\le 30$ días), con stock crítico y vigentes ($> 30$ días).
* **Pasos:**
  1. Ingresar a `/semaforo` como `ADMIN_CENTRAL` y filtrar por un establecimiento.
  2. Ingresar a `/semaforo` como `QF` o `MEDICO`.
  3. Abrir un lote desde el enlace **Ver** del semáforo y cambiar su estado a `retirado`.
* **Resultado esperado:**
  1. Muestra las 4 tarjetas resumen con los conteos exactos y las 3 tablas de detalle filtradas.
  2. Para `QF` y `MEDICO` oculta el filtro de establecimiento y muestra solo los lotes de su IPRESS.
  3. Al retirar el lote vencido, deja de contabilizarse en la alerta roja del semáforo.

### CP-06 · Control de acceso por roles (`InventarioPolicy`)
* **Precondición:** Lotes pertenecientes a dos establecimientos distintos (IPRESS A e IPRESS B).
* **Pasos:**
  1. Iniciar sesión como `QF` de IPRESS A e intentar abrir `/inventarios/{id}` o `/inventarios/{id}/edit` de un lote de IPRESS B.
  2. Iniciar sesión como `MEDICO` de IPRESS A y abrir un lote de IPRESS A.
  3. Con el mismo `MEDICO`, intentar abrir `/inventarios/create` o un lote de IPRESS B.
* **Resultado esperado:**
  1. Devuelve `403 Forbidden` al intentar acceder a registros de otro establecimiento.
  2. Permite ver la ficha del lote de su establecimiento sin botones de edición ni cambio de estado.
  3. Devuelve `403 Forbidden` en rutas de creación o establecimientos ajenos.

---

## 5. Verificación final

* [x] Zona horaria configurada en `America/Lima`.
* [x] Restricción `inventarios_estado_check` actualizada en PostgreSQL incluyendo `retirado`.
* [x] Pruebas manuales de `RF10` a `RF16` y `RN02` a `RN06` completadas sin errores 500.