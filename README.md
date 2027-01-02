# bienvenida-laravel

Proyecto Demo sobre Laravel

El código de esta rama o commit aborda los formularios y controladores **sin persistir la información** en la base de datos


## Fuera el alcance
### Automatización de los elementos de un Model (Resources, Controllers, Migrations y Requests) mediante Artisan
La creación de migrations, contollers y resources puede automatizarse para un objeto dado. Por ejemplo, supongamos
que queremos implementar una gestión de ordenes. La creación de todos los elementos en laravel se puede automatizar
mediante el siguiente comando

```shell
php artisan make:model Order --migration --controller --resrouce --requests
```

O mediante la versión corta de las opciones

```shell
php artisan make:model Order -crRm
```

Más información, https://laravel.com/php/docs/13.x/eloquent#generating-model-classes

**IMPORTANTE**: Será necesario implementar los campos (fields) de `Orders`
