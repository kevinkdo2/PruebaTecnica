
1. **Modelado e Historial:** Relaciones sólidas de base de datos entre `categories` (Categorías), `products` (Productos) y `sales` (Ventas).

2. **CRUD Dinámico con AJAX:** Toda la gestión de productos (Crear, Listar, Editar y Eliminar) se realiza en una sola página mediante **ventanas modales** interactivas controladas por jQuery, previniendo recargas completas del navegador.

3. **Validación Segura:** Validaciones robustas en backend usando **FormRequest** de Laravel (`StoreProductRequest.php`), con manejo de errores asíncronos en la UI y protección con token CSRF en cada petición AJAX.

4. **Lógica SQL Avanzada:** Uso de **tablas temporales en MySQL** (`tmp_sales_summary`) con agrupamiento e `INNER JOIN` para procesar el total de ventas e ingresos del mes actual de forma rápida y optimizada, asegurando la destrucción de la tabla al finalizar para ahorrar memoria.

5. **Reportes PDF:** Plantilla formal de DomPDF estilizada para impresión corporativa con pie de página y paginación dinámicas.

---

## Instrucciones de Instalación desde Cero

Sigue estos pasos para levantar el proyecto en tu entorno local:

### 1. Clonar o descargar el proyecto
Sitúate en tu directorio de trabajo y abre tu terminal de comandos.

### 2. Instalar dependencias de PHP con Composer
Ejecuta el siguiente comando para instalar todos los paquetes del Framework y la librería PDF:
```bash
composer install
```

### 3. Configurar las Variables de Entorno (`.env`)
Duplica o renombra el archivo `.env.example` a `.env` si no existe:
```bash
cp .env.example .env
```
Abre el archivo `.env` en tu editor de código y configura los datos de acceso a tu base de datos de MySQL local (como XAMPP o Laragon):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=PruebaTecnicaBD
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Crear la Base de Datos
Desde MySQL Workbench (o phpMyAdmin), crea la base de datos con el mismo nombre configurado en el `.env`:
```sql
CREATE DATABASE PruebaTecnicaBD;
```

### 5. Generar la Llave de la Aplicación
```bash
php artisan key:generate
```

### 6. Ejecutar las Migraciones y Seeders (Datos de Prueba)
Este comando creará la estructura relacional de tablas de la base de datos en el orden cronológico adecuado y cargará automáticamente categorías, productos y ventas de prueba (mes en curso):
```bash
php artisan migrate --seed
```

### 7. Iniciar el Servidor de Desarrollo Local
```bash
php artisan serve
```
Abre en tu navegador la dirección web indicada:
👉 [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 📐 Decisiones de Diseño y Buenas Prácticas
* **Eager Loading:** Se optimizó la consulta del listado de productos usando `Product::with('category')->get()` para prevenir el problema de rendimiento N+1.
* **Seguridad:** Peticiones AJAX en jQuery configuradas globalmente para incluir las cabeceras `X-CSRF-TOKEN` previniendo ataques de tipo CSRF.
* **Limpieza de Recursos:** La tabla temporal se destruye en un bloque `finally` para asegurar que, incluso ante excepciones imprevistas, la memoria del motor MySQL quede liberada.
