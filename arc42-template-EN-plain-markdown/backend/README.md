# ERP UMB — Backend

API REST ligera en PHP 8+ con PDO y arquitectura Controller → Service → Repository → Database.

## Ejecutar

Desde la carpeta `backend`:

```bash
php -S localhost:8000 -t public
```

Configura las variables de entorno del archivo `.env.example` en tu entorno local. PHP no carga `.env` automáticamente; en XAMPP/WAMP puedes definirlas en la configuración del servidor o adaptar `config/database.php` para tu entorno local.
