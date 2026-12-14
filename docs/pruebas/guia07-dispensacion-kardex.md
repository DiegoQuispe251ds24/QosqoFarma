# Guía 07 · Verificación de Dispensación (FEFO), Movimientos y Panel de Alertas

## 1. Registro automático en Historial de Movimientos (`/kardex`)
1. **Alta de lote:** En `Inventarios -> + Registrar lote`, crear un lote con `50` unidades. Verificar en la ficha del lote y en `Movimientos` el registro `Entrada de lote` (`0 -> 50`).
2. **Ajuste manual:** Editar el stock del lote a `45` unidades. Verificar el movimiento `Ajuste negativo (-)` (`45` final, diferencia `-5`).
3. **Baja / Retiro:** Cambiar el estado del lote a `Retirado` y confirmar el registro `Baja / Retiro` en el historial.

## 2. Dispensación con reparto automático FEFO (`/dispensaciones`)
1. **Preparación:** Contar con dos lotes activos y vigentes del **mismo medicamento** (`nombre_generico`, `concentracion` y `forma_farmaceutica`) en una misma IPRESS:
   - Lote A: `10` unidades, vencimiento próximo.
   - Lote B: `30` unidades, vencimiento posterior.
2. **Ejecución:** En `Dispensación -> + Nueva dispensación`, solicitar `15` unidades de ese medicamento.
3. **Resultado esperado:**
   - La constancia (`DISP-...`) desglosa `10 u.` del Lote A y `5 u.` del Lote B.
   - El Lote A pasa automáticamente a estado `Agotado` (`stock = 0`) y el Lote B queda en `25` unidades.
   - En `Movimientos` figuran dos salidas vinculadas al código `DISP-...`.

## 3. Validaciones y control por roles
1. **Stock insuficiente:** Intentar dispensar una cantidad mayor al stock vigente total; el sistema debe rechazar la operación sin modificar ningún lote.
2. **Lotes no elegibles:** Los lotes en estado `Vencido`, `Retirado` o con `fecha_vencimiento <= hoy` no deben sumarse al stock disponible ni descontarse.
3. **Aislamiento por establecimiento:** Un usuario con rol `QF` solo visualiza y opera sobre su IPRESS asignada; un rol de solo lectura no ve los botones `+ Nueva dispensación` ni `+ Registrar lote`.