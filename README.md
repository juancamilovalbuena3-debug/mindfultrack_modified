# Proyecto GAES 2

Este repositorio contiene la documentación, diagramas y scripts SQL del proyecto académico **GAES 2**.

## Contenido principal
- **Base de datos**: scripts SQL, procedimientos almacenados y diagramas.
- **Arquitectura de software**: diagramas UML, despliegue y componentes.
- **Diseño web**: interfaces, páginas de error y prototipos.
- **Documentos**: informes, listas de chequeo y presentaciones.

## Uso
Este proyecto está enfocado en documentación y ejemplos académicos, no en un sistema ejecutable.

---
👨‍💻 Proyecto académico para fines de aprendizaje.


## Modificaciones realizadas (automatizadas)
- Seguridad (seguridad.php) para controlar acceso.
- Header/footer con Bootstrap para mejor usabilidad.
- Login y registro actualizados para guardar y usar 'rol' (admin/user). Registro intenta crear la columna si no existe.
- CRUD de Tareas (tasks/) con validación básica.
- Página de Reportes (reports.php) con filtros por fecha y estado.
- Migrations folder with SQL to add role column.

### Nota
Para que las nuevas columnas existan en la base de datos, ejecute las sentencias SQL en `migrations/001_add_rol_column.sql` o permita que `registro.php` intente añadir la columna automáticamente.
