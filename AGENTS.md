# Instrucciones para agentes de código

## Stack y entrada al proyecto

- Laravel 12, PHP 8.2+, Livewire 4, Alpine.js 3, Tailwind/Vite, Pest 3 y Spatie Permission.
- Arranque completo: `composer setup` (dependencias, `.env`, clave, migraciones y build).
- Desarrollo: `composer dev`; ejecuta servidor, cola, Pail y Vite.
- Frontend aislado: `npm run dev`; producción: `npm run build`.
- Pruebas: `php artisan test` o `composer test`.
- Formato PHP: `./vendor/bin/pint`.
- Las rutas HTTP están centralizadas en `routes/web.php`; autenticación en `routes/auth.php`.

## Arquitectura

- El dominio principal usa Livewire: clases en `app/Livewire/<Área>/<Componente>.php` y vistas en `resources/views/livewire/<área>/<componente>.blade.php`.
- Los componentes se montan con `@livewire('area.componente')`; conserve esta correspondencia de namespaces y nombres kebab-case.
- Use controladores para respuestas HTTP, descarga de PDFs y acciones de entrada; use Livewire para CRUD interactivo y tablas paginadas.
- Los modelos principales viven en `app/Models`. Mantenga `$fillable`, relaciones tipadas y los traits de auditoría correspondientes al patrón existente.
- La autorización combina middleware `auth`, `check.new.user`, permisos de Spatie y permisos explícitos en controladores Livewire.
- `Gate::before` concede todas las abilities al rol `super-admin` desde `AppServiceProvider`.

## Convenciones y restricciones

- Implemente filtros/paginación Livewire mediante `WithPagination` y restablezca la página en `updatingFilters()` o el hook equivalente.
- Use `rules()`/`validateOnly()` para validaciones reactivas y conserve mensajes y claves compatibles con la interfaz en español.
- Use los eventos `notify` existentes para notificaciones de éxito/error de Livewire.
- Los registros principales pueden registrar creación, edición y eliminación mediante los traits `TracksCreacion`, `TracksEdicion` y `TracksEliminacion`.
- Respete SoftDeletes y las tablas de auditoría/respaldo al modificar eliminaciones o ediciones.
- Mantenga las migraciones existentes y cree una nueva migración para cambios de esquema; no edite migraciones ya aplicadas salvo que el flujo del proyecto lo exija.
- El nombre de tabla irregular `resumens` pertenece al modelo `Resumen`; no lo renombre como `resumenes`.
- Las cargas de archivos Livewire requieren `WithFileUploads`; guarde y valide archivos según el patrón de los componentes `Resumen`, `Cargamento` y `Cintillos`.

## Middleware y navegación

- `check.new.user` redirige a `/nueva-clave` mientras `new_user` sea verdadero. No omita esta ruta al modificar redirecciones o guardas.
- Las rutas protegidas pueden exigir permisos como `resumen.index`, `cargamento.create`, `parcela.edit` o permisos de auditoría/catálogo.
- El layout principal consume cintillos compartidos como `cintilloClaro` y `cintilloOscuro` desde `AppServiceProvider`; ejecute migraciones antes de asumir que estas tablas existen.

## Pruebas y validación

- Pest usa SQLite en memoria según `phpunit.xml`; no dependa de datos externos ni cambie el entorno salvo necesidad.
- Antes de cerrar cambios funcionales, ejecute al menos `php artisan test` y `./vendor/bin/pint --test` si se modificó PHP.
- Para cambios de vistas/assets, valide también `npm run build`.
- Mantenga las pruebas alineadas con las rutas reales: `/` redirige a `/home` o `/login`, y la autenticación principal redirige a `home`, no a `dashboard`.
- Después de cambios en `routes/web.php`, `bootstrap/app.php` o middleware, revise permisos, redirecciones y el caso de usuario nuevo.

## Documentación de referencia

- Instalación y descripción base: [README.md](README.md).
- Configuración de Laravel: [bootstrap/app.php](bootstrap/app.php).
- Rutas principales: [routes/web.php](routes/web.php).
- Dependencias y scripts: [composer.json](composer.json), [package.json](package.json).
- Entorno de pruebas: [phpunit.xml](phpunit.xml).
