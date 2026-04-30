# 🚀 Proyecto Laravel CRUD

Este proyecto fue realizado con Laravel para enseñar conceptos como:

- Rutas
- Controladores
- Migraciones
- Eloquent ORM
- CRUD
- Blade
- Base de datos MySQL

---

# 📌 Requisitos Previos

Antes de ejecutar el proyecto necesitas instalar:

## 1. PHP

Descargar PHP o XAMPP:

- https://www.php.net/downloads.php
- https://www.apachefriends.org/es/index.html

Verificar instalación:

```bash
php -v
```

---

## 2. Composer

Laravel usa Composer para manejar dependencias.

Descargar:

https://getcomposer.org/

Verificar:

```bash
composer -V
```

---

## 3. Node.js

Laravel usa Node.js para Vite y assets.

Descargar:

https://nodejs.org/

Verificar:

```bash
node -v
npm -v
```

---

## 4. Git

Descargar:

https://git-scm.com/downloads

Verificar:

```bash
git --version
```

---

## 5. Visual Studio Code

Descargar:

https://code.visualstudio.com/

---

# 📥 Clonar el Proyecto

## 1. Abrir Visual Studio Code

Abrir la terminal:

```bash
Ctrl + ñ
```

o:

```bash
Terminal -> New Terminal
```

---

## 2. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
```

Ejemplo:

```bash
git clone https://github.com/usuario/proyecto.git
```

---

## 3. Entrar a la carpeta

```bash
cd nombre-del-proyecto
```

---

# 📦 Instalar Dependencias

## Instalar dependencias de Laravel

```bash
composer install
```

---

## Instalar dependencias de Node

```bash
npm install
```

---

# ⚙️ Configurar Variables de Entorno

## 1. Crear archivo `.env`

Linux / Mac:

```bash
cp .env.example .env
```

Windows:

```bash
copy .env.example .env
```

---

## 2. Generar clave de Laravel

```bash
php artisan key:generate
```

---

# 🗄️ Configurar Base de Datos

## 1. Crear base de datos

Abrir phpMyAdmin o MySQL Workbench y crear una base de datos.

Ejemplo:

```text
crud_laravel
```

---

## 2. Configurar `.env`

Buscar estas líneas:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Modificar según tu configuración.

---

# 🧱 Ejecutar Migraciones

Esto creará automáticamente las tablas.

```bash
php artisan migrate
```

---

## (Opcional) Ejecutar Seeders

Si el proyecto incluye datos de prueba:

```bash
php artisan db:seed
```

o:

```bash
php artisan migrate:fresh --seed
```

---

# ▶️ Ejecutar el Proyecto

## 1. Iniciar servidor Laravel

```bash
php artisan serve
```

Laravel mostrará algo así:

```text
http://127.0.0.1:8000
```

---

## 2. Ejecutar Vite

Abrir otra terminal y ejecutar:

```bash
npm run dev
```

---

# ✅ Proyecto Funcionando

Abrir en navegador:

```text
http://127.0.0.1:8000
```

---

# 📚 Comandos Útiles

## Crear controlador

```bash
php artisan make:controller UserController
```

---

## Crear modelo

```bash
php artisan make:model User
```

---

## Crear migración

```bash
php artisan make:migration create_users_table
```

---

## Limpiar caché

```bash
php artisan optimize:clear
```

---

# 🛠️ Tecnologías Utilizadas

- Laravel
- PHP
- MySQL
- Blade
- Tailwind CSS
- Vite

---

# ❌ Problemas Comunes

## Error de dependencias

```bash
composer dump-autoload
```

---

## Error con `.env`

Verifica que exista el archivo `.env`.

---

## Error de base de datos

Verifica:

- MySQL iniciado
- Usuario y contraseña correctos
- Base de datos creada

---

# 👨‍💻 Autor

Proyecto realizado con fines educativos para aprender Laravel, rutas, controladores, migraciones y Eloquent ORM.
