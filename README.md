# PHP CRUD con Sesiones

Aplicación web en **PHP nativo** que implementa un CRUD de usuarios utilizando variables de sesión (`$_SESSION`) como almacenamiento, sin base de datos ni frameworks.

---

## Funcionalidades

-  **Crear** usuarios con nombre, apellido y fecha/hora automática de registro
-  **Listar** todos los usuarios almacenados en sesión
-  **Editar** nombre y apellido (la fecha de registro original se conserva)
-  **Eliminar** usuarios con confirmación previa (modal)
-  Mensajes flash de éxito y error
-  Validación de campos (obligatorios, longitud, caracteres permitidos)
-  Protección XSS con `htmlspecialchars`
-  Redirección Post/Redirect/Get para evitar reenvíos de formulario
-  Interfaz limpia y responsiva con CSS puro

---

## Estructura del proyecto

```
php-crud-sesiones/
├── index.php               # Listado de usuarios
├── create.php              # Formulario de creación
├── edit.php                # Formulario de edición
├── actions/
│   ├── store.php           # Procesa la creación
│   ├── update.php          # Procesa la edición
│   └── delete.php          # Procesa la eliminación
├── includes/
│   ├── session.php         # Manejo de sesiones y operaciones CRUD
│   └── helpers.php         # Mensajes flash, errores, validación
├── assets/
│   └── css/
│       └── style.css       # Estilos de la interfaz
└── README.md
```

---

## Requisitos

- PHP **7.4** o superior
- Servidor web con soporte PHP (Apache, Nginx, o el servidor integrado de PHP)

---

## Instalación y ejecución

### XAMPP

1. Copia la carpeta `php-crud-sesiones` dentro de `htdocs` (XAMPP) o `www` (WAMP).
2. Inicia Apache desde el panel de control.
3. Abre: [http://localhost/php-crud-sesiones](http://localhost/php-crud-sesiones)


## Decisiones técnicas

| Aspecto | Decisión |
|---|---|
| Almacenamiento | `$_SESSION` (array indexado, re-indexado tras eliminar) |
| Seguridad salida | `htmlspecialchars()` en todas las vistas |
| Flujo de formularios | Post → Redirect → Get para evitar reenvíos |
| Validación | Función `validateUserInput()` en `helpers.php` |
| Mensajes flash | Guardados en sesión, leídos y eliminados en la siguiente vista |
| Input antiguo | Guardado en sesión para repoblar formularios tras error |

---

## Notas

- Los datos **no persisten** entre sesiones: al cerrar el navegador o reiniciar el servidor los datos se pierden (comportamiento esperado al usar solo `$_SESSION`).
- No se utilizan bases de datos, frameworks ni librerías externas.
