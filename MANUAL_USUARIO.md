# 📦 MANUAL DE USUARIO - InventarioPro

## 🚀 INTRODUCCIÓN

**InventarioPro** es un sistema completo de gestión de inventario diseñado para pequeños y medianos negocios. Permite controlar productos, ventas, reportes y usuarios de manera fácil y profesional.

---

## 🔐 1. INICIO DE SESIÓN

### Acceder al Sistema
1. Abrir navegador web
2. Ir a la dirección del sistema
3. Ingresar **usuario** y **contraseña**
4. Hacer clic en **"Entrar"**

### Credenciales por Defecto
- **Usuario**: admin
- **Contraseña**: admin123

> ⚠️ **Importante**: Cambiar la contraseña por defecto inmediatamente

---

## 🏠 2. DASHBOARD (PANEL PRINCIPAL)

### Información Mostrada
- **Total de Productos**: Cantidad de productos registrados
- **Stock Bajo**: Productos con inventario ≤ 5 unidades
- **Valor del Inventario**: Valor total en dinero
- **Ventas del Día**: Ingresos del día actual

### Alertas de Stock Bajo
- Lista productos que necesitan reabastecimiento
- Botón directo para editar y reabastecer
- Se actualiza automáticamente

---

## 📦 3. GESTIÓN DE PRODUCTOS

### 3.1 Ver Productos
- **Menú**: Productos
- **Información mostrada**: ID, Nombre, Código, Categoría, Precio, Stock
- **Alertas visuales**: Productos con stock bajo en rojo

### 3.2 Buscar y Filtrar
1. Hacer clic en **"Búsqueda y Filtros"**
2. **Opciones disponibles**:
   - Buscar por nombre
   - Filtrar por categoría
   - Solo productos con stock bajo
   - Ordenar por: ID, nombre, precio, stock
   - Dirección: ascendente/descendente

### 3.3 Crear Producto Nuevo
1. **Productos** → **"+ Nuevo Producto"**
2. **Llenar campos**:
   - Nombre del producto
   - Categoría
   - Precio
   - Stock inicial
3. **Guardar Producto**
4. **Código de barras** se genera automáticamente

### 3.4 Editar Producto
1. En la lista, hacer clic en botón **amarillo** (editar)
2. Modificar información necesaria
3. **Actualizar Producto**

### 3.5 Eliminar Producto
- Solo **administradores** pueden eliminar
- **No se puede eliminar** productos con ventas registradas
- Botón **rojo** para eliminar (si está disponible)

---

## 🛒 4. SISTEMA DE VENTAS

### 4.1 Ver Historial de Ventas
- **Menú**: Ventas
- **Información**: ID, Producto, Cantidad, Precio, Total, Fecha
- **Total general** al final de la tabla

### 4.2 Registrar Nueva Venta
1. **Ventas** → **"+ Nueva Venta"**
2. **Seleccionar producto** del dropdown
3. **Cantidad** a vender
4. **Precio se carga automáticamente**
5. **Total se calcula automáticamente**
6. **Registrar Venta**

> ✅ **El stock se reduce automáticamente**

### 4.3 Validaciones
- No se puede vender más stock del disponible
- Precio y cantidad deben ser mayores a 0
- Producto debe existir en inventario

---

## 📊 5. CÓDIGOS DE BARRAS

### 5.1 Ver Código de Barras
- En lista de productos, hacer clic en botón **azul** 📊
- Se abre en nueva ventana
- **Formato**: INV000001, INV000002, etc.

### 5.2 Buscar por Código
1. **Menú**: Códigos de Barras
2. **Escanear o escribir** código
3. **Buscar Producto**
4. Te lleva directamente al producto

### 5.3 Uso con Celular
- Usar app de escaneo de códigos
- Copiar código escaneado
- Pegar en el buscador del sistema

---

## 📈 6. REPORTES Y ANÁLISIS

### 6.1 Reportes Básicos
- **Menú**: Reportes
- **Información disponible**:
  - Días con ventas (últimos 30 días)
  - Ventas totales del período
  - Total de transacciones
  - Promedio diario de ventas

### 6.2 Top Productos
- **5 productos más vendidos**
- Cantidad vendida y ingresos generados
- Actualizado en tiempo real

### 6.3 Análisis de Rentabilidad (Solo Administradores)
- **Ganancia por producto**
- **Margen de ganancia** en porcentaje
- **Productos más rentables**
- Comparación costo vs precio de venta

### 6.4 Reportes Personalizados (Solo Administradores)
1. **Reportes** → **"Reportes Personalizados"**
2. **Seleccionar fechas** específicas
3. **Generar Reporte**
4. Análisis detallado del período

---

## 💾 7. EXPORTAR DATOS

### 7.1 Exportar Productos
- **Menú**: Exportar Datos
- **Opciones**:
  - **Excel (CSV)**: Para análisis en Excel
  - **PDF**: Para imprimir lista

### 7.2 Exportar Ventas
- **Todas las ventas**: Historial completo
- **Por fechas**: Seleccionar período específico
- **Formato Excel** compatible con análisis

### 7.3 Backup de Seguridad (Solo Administradores)
- **Descarga completa** de la base de datos
- **Archivo .sql** para restaurar sistema
- **Recomendado**: Hacer backup semanal

---

## 👥 8. GESTIÓN DE USUARIOS (Solo Administradores)

### 8.1 Ver Usuarios
- **Menú**: Usuarios
- **Información**: Usuario, Email, Rol, Último login

### 8.2 Crear Usuario
1. **Usuarios** → **"+ Nuevo Usuario"**
2. **Datos requeridos**:
   - Nombre de usuario
   - Email
   - Contraseña
   - Rol (Administrador/Empleado)

### 8.3 Roles de Usuario
- **Administrador**: Acceso completo al sistema
- **Empleado**: Sin acceso a usuarios, reportes limitados

### 8.4 Editar Usuario
- Cambiar información básica
- **No incluye contraseña** (cambiar por separado)

---

## 🔑 9. CAMBIAR CONTRASEÑA

### Proceso
1. **Menú usuario** (esquina superior derecha)
2. **"Cambiar Contraseña"**
3. **Ingresar**:
   - Contraseña actual
   - Nueva contraseña
   - Confirmar nueva contraseña
4. **Cambiar Contraseña**

### Recomendaciones de Seguridad
- Mínimo 6 caracteres
- Combinar letras, números y símbolos
- No usar información personal
- Cambiar regularmente

---

## 🔔 10. NOTIFICACIONES

### Tipos de Notificaciones
- **Éxito** (verde): Operaciones completadas
- **Error** (rojo): Problemas o fallos
- **Advertencia** (amarillo): Situaciones importantes
- **Información** (azul): Datos generales

### Comportamiento
- **Aparecen** en esquina superior derecha
- **Desaparecen automáticamente** después de 5 segundos
- **Botón X** para cerrar manualmente

---

## ❓ 11. SOLUCIÓN DE PROBLEMAS

### Problemas Comunes

#### No puedo eliminar un producto
- **Causa**: El producto tiene ventas registradas
- **Solución**: Los productos con historial de ventas no se pueden eliminar

#### Error al registrar venta
- **Verificar**: Stock suficiente disponible
- **Verificar**: Cantidad mayor a 0
- **Verificar**: Producto seleccionado correctamente

#### No veo el menú "Usuarios"
- **Causa**: Solo administradores ven este menú
- **Solución**: Contactar administrador del sistema

#### Olvidé mi contraseña
- **Solución**: Contactar administrador para resetear

### Contacto de Soporte
- **Email**: soporte@inventariopro.com
- **Teléfono**: [Número de soporte]
- **Horario**: Lunes a Viernes, 9:00 AM - 6:00 PM

---

## 📋 12. MEJORES PRÁCTICAS

### Uso Diario
1. **Revisar dashboard** al iniciar el día
2. **Verificar alertas** de stock bajo
3. **Registrar ventas** inmediatamente
4. **Hacer backup** semanalmente

### Mantenimiento
- **Actualizar stock** regularmente
- **Revisar reportes** mensualmente
- **Cambiar contraseñas** cada 3 meses
- **Capacitar empleados** nuevos

### Seguridad
- **Cerrar sesión** al terminar
- **No compartir** credenciales
- **Usar contraseñas** seguras
- **Hacer backups** regulares

---

## 📞 SOPORTE TÉCNICO

Para soporte técnico, capacitación adicional o consultas:

**InventarioPro - Soporte Técnico**
- 📧 Email: soporte@inventariopro.com
- 📱 WhatsApp: [Número]
- 🌐 Web: www.inventariopro.com

---

*Manual de Usuario v1.0 - InventarioPro*
*Última actualización: [18-11-25]*