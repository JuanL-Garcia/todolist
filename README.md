
# ToDo List

Proyecto generado como parte de una prueba técnica.

## Como Instalar

1.- Clone el repositorio a su equipo local
    Abra la terminal o Git Bash, navegue hasta el directorio donde guardara el proyecto. Ejecute el siguiente comando:
    
    git clone https://github.com/JuanL-Garcia/todolist.git

2.- Navegue hasta el directorio del proyecto.

    cd your-folder-name

3.- Instale las dependencias. Los archivos composer.json contienen la lista de paquetes requeridos para que el proyecto funcione de manera correcta, use el comando:

    composer install

4.- Configure la base de datos, abra el archivo .env y realice la siguiente configuracion con los datos de su conexion a BD:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=todolist
    DB_USERNAME=root
    DB_PASSWORD=

5.- Ejecute las migraciones de la Base de Datos para crear las tablas necesarias:

    php artisan migrate

6.- Ejecute el proyecto, utilice el siguiente comando para ejecutar el proyecto laravel:

    composer run dev

Si todo el proceso ha sido exitoso deberia de poder iniciar la ejecucion de la aplicacion.