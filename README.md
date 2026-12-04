# Distribuidora de Agua Potable ? API

Servidor Laravel que administra la base de datos, autenticaci?n, cat?logo, pedidos y pagos. Proporciona servicios HTTP para el administrador y el cliente.

## Instalaci?n

1. Copia .env.example a .env y configura la conexi?n a MySQL.
2. Ejecuta composer install y php artisan key:generate.
3. Configura Cloudinary y PayPal Sandbox si usar?s im?genes o pagos. PAYPAL_RETURN_BASE_URL debe apuntar al cliente (http://127.0.0.1:8001).
4. Importa la base de datos existente o ejecuta las migraciones apropiadas para una instalaci?n nueva. Para la primera cuenta administrativa, con el rol Administrador ya creado, usa php artisan admin:create-first.
5. Inicia php artisan serve --port=8000.

El cat?logo p?blico est? en /api/catalogo/productos; las operaciones administrativas requieren un token. Mant?n las credenciales ?nicamente en .env.

## Repositorios del sistema

- [Administrador](https://github.com/Delicsyd/Distribuidora_de_Agua_Potable)
- [API](https://github.com/Delicsyd/Distribuidora_de_Agua_Potable_API)
- [Cliente](https://github.com/Delicsyd/Distribuidora_de_Agua_Potable_Cliente)
