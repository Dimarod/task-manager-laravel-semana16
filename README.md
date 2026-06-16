# Proyecto: Task Manager - Laravel

## Descripción
Sistema de gestión de tareas desarrollado bajo el patrón MVC con Laravel, cumpliendo con los requerimientos de la semana 16.

## Funcionalidades implementadas
1. **Categorías:** CRUD completo vinculado a tareas mediante relaciones (Foreign Key).
2. **Fecha de vencimiento:** Alerta visual automática cuando la tarea está vencida.
3. **Contador:** Resumen en tiempo real de tareas totales, pendientes y completadas.
4. **Búsqueda:** Filtrado dinámico por título, descripción y categoría.

## Instrucciones de instalación
1. Clonar el repositorio.
2. Ejecutar `composer install`.
3. Configurar el archivo `.env` con la base de datos local.
4. Ejecutar `php artisan migrate --seed` para crear las tablas y las categorías iniciales.
5. Ejecutar `php artisan serve`.