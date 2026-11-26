# Wallet API API REST en Laravel para Manager de una Bliblioteca. 
## Requisitos- PHP 8.2+ Composer 2- MySQL 8 
## Instalación    
git clone 'git@github.com:gbenitez/prueba_biblioteca.git'   
cd prueba_biblioteca    
composer install    
cp .env.example .env    

DB_CONNECTION=mysql  
DB_HOST=127.0.0.1  
DB_PORT=3306  
DB_DATABASE=biblioteca_app 
DB_USERNAME=root  
DB_PASSWORD= 

php artisan key:generate    
# configurar DB_* en .env    
php artisan migrate --seed   
php artisan db:seed --class=CategoriesSeeder   
php artisan serve 
## Pruebas    
php artisan test 
## Endpoints 
| Método | Ruta | Descripción | 
|---|---|---| 
| GET | /books | Agregar y listas de libros  | 
| GET | /categories | lista de categorias | 
