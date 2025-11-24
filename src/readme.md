# Tienda online de productos

Proyecto de tienda online sencilla para gestionar un catálogo de productos con categorías.  
Permite listar, buscar, crear, editar y eliminar productos, con sistema de login para el usuario administrador.

---

## 1. Descripción

Esta aplicación web es una pequeña tienda online desarrollada en PHP donde se gestionan productos almacenados en una base de datos PostgreSQL.

Las funcionalidades principales son:

- Listado de todos los productos.
- Búsqueda de productos por marca o modelo.
- Visualización de los detalles de un producto.
- Alta de nuevos productos (solo administrador).
- Edición y eliminación de productos (solo administrador).
- Gestión de categorías.
- Subida de imagen asociada al producto.
- Sistema de login/logout para controlar el acceso a las operaciones de administración.

---

## 2. Tecnologías utilizadas

**Stack principal**

- PHP 8 (programación orientada a objetos).
- PostgreSQL (base de datos relacional).
- Servidor web Apache (a través de Docker).
- HTML5, CSS3.
- Bootstrap 5 (estilos y maquetación).
- Docker y Docker Compose.

**Librerías y dependencias PHP**

- `composer` (gestor de dependencias).
- `vlucas/phpdotenv` para cargar variables de entorno desde el archivo `.env`.
- Autoload PSR-4 de Composer para cargar automáticamente las clases de `config`, `models` y `services`.

---

## 3. Estructura del proyecto

Estructura de carpetas y archivos principales:

.
├── docker-compose.yml
├── Dockerfile
├── composer.json
├── composer.lock
├── .env
├── database/
│   └── init.sql              # Script de creación de la BD y tablas
├── src/
│   ├── index.php             # Página principal: listado y búsqueda de productos
│   ├── create.php            # Crear producto (solo admin)
│   ├── update.php            # Editar producto (solo admin)
│   ├── delete.php            # Eliminar producto (solo admin)
│   ├── detals.php            # Detalles del producto
│   ├── login.php             # Formulario de login
│   ├── logout.php            # Cierre de sesión
│   ├── uploads/              # Imágenes de los productos
│   ├── config/
│   │   └── Config.php        # Clase Singleton de conexión a la BD y rutas
│   ├── models/
│   │   ├── Producto.php      # Modelo de producto
│   │   └── Categoria.php     # Modelo de categoría
│   │   ├── User.php      # Modelo de User

│   ├── services/
│   │   ├── ProductosService.php   # Lógica de negocio de productos
│   │   ├── CategoriasService.php  # Lógica de negocio de categorías
│   │   └── SessionService.php     # Gestión de sesión y usuario logueado
│   │   └── UsersService.php 
│   └── views/
│       ├── layout/
│       │   ├── header.php    # Cabecera HTML + menú de navegación
│       │   └── footer.php    # Pie de página
│       └── productos/        # Vistas específicas de productos (si se usan)
└── vendor/                   # Dependencias instaladas con Composer

## 4. Requisitos previos

	Para ejecutar el proyecto con Docker:
	Git
	Docker y Docker Compose
	Conexión a Internet para descargar las imágenes de Docker y las dependencias de Composer. 

## 5. Instrucciones de instalación
	5.1 Clonar el repositorio
	
	git clone https://github.com/dolores-arpei/tiendaOnlinePHP_Servidor.git
	cd tiendaOnlinePHP_Servidor

	5.2 Configurar variables de entorno

	En la raíz del proyecto hay un archivo .env.
	
		APP_PORT=8080

		POSTGRES_DB=tienda
		POSTGRES_USER=admin
		POSTGRES_PASSWORD=admin
		POSTGRES_PORT=5432

	5.3 Levantar los contenedores: 
	
	docker-compose up -d --build

	5.4 Instalar dependencias de PHP (Composer)

	Entrar al contenedor de PHP y ejecutar Composer:

		docker exec -it php_app bash
		composer install
		exit

		NOTA: php_app es el nombre del contenedor definido en docker-compose.yml.

	5.5 Acceder a la aplicación

	Abrir el navegador y entrar en:

		http://localhost:8080/

## 6. Uso básico de la aplicación

	1. Página de inicio (/)

Muestra un listado de todos los productos.

Tiene un buscador por marca o modelo.

Cada producto muestra información básica (marca, modelo, precio, categoría e imagen).

	2. Login

	En el menú aparece el enlace “Login”.

	Introducir las credenciales del admin/user, por ejemplo:

		Usuario: admin / user

		Contraseña: admin1 / user1

	3. Zona de administración (solo admin)

	Una vez logueado:

		Botón “Nuevo producto” para crear un producto.
	
		En cada fila del listado aparecen botones de Editar, Detalle, Imágen y Eliminar.

	Al crear un producto se puede:

		Seleccionar la categoría.

		Subir una imagen (se guarda en src/uploads/).

	4. Logout

		En el menú aparece el enlace “Logout” para cerrar sesión.

## 7. Autores y créditos

	Dolores Argandoña Peiró – @dolores-arpei https://github.com/dolores-arpei

	Proyecto realizado para el módulo Desarrollo web en entorno servidor (DWES) del GRado Superior Desarrollo de Aplicaciones Web.

## 8. Licencia

Este proyecto está bajo una licencia 
[Creative Commons Atribución-NoComercial-CompartirIgual 4.0 Internacional](https://creativecommons.org/licenses/by-nc-sa/4.0/deed.es).

Esto significa que puedes:

- Usar y modificar el código con fines **no comerciales**.
- Compartirlo, siempre que:
  - Des crédito al autor original.
  - Indiques si has hecho cambios.
  - Lo distribuyas con la **misma licencia** (CC BY-NC-SA 4.0).