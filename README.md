# Hola Mundo · Symfony (demo ligera)

Portal de demostración del framework **Symfony**, parte de una serie de 9 portales
"Hola Mundo" (uno por framework PHP) con un **cuadro comparativo** común.

> Tipo: **demo ligera** (`index.php` + `config.php` que imitan el estilo de Symfony,
> sin instalar todo el framework). Muestra 5 funciones (mezcla de reales y descritas)
> y la tabla comparativa de los 9 frameworks.

## Ejecutar en local
```bash
php -S localhost:8000
```
## Docker
```bash
docker build -t php-symfony . && docker run -p 8080:80 php-symfony
```
Despliegue en Coolify: Build Pack **Dockerfile**, puerto **80**.
