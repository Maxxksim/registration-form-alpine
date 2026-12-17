PHP 8.3 MySQL 8.4  

Steps to start the project:  

Clone the project to yourself  
Copy .env.example to .env in root directory   
Open a terminal in root directory  
Start docker if you didn't it before  

Enter the commands in the terminal:  
1)composer install  
2)npm install  
3)npm run build  
4)docker compose up -d  
5)php artisan key:generate  
6)php artisan migrate --seed --seeder=AdminSeeder   
7)php artisan serve  

And after the steps above the app will be available at http://localhost:8000  
Url to get admin panel: http://localhost:8000/admin/panel  
Credentials to admin panel:  
username: admin  
password: admin  