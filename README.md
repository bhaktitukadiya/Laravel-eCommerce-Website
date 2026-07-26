
## for super admin 
php artisan tinker

$user=User::create([
'name'=>'Administrator',
'email'=>'admin@gmail.com',
'password'=>bcrypt('password')
]);

$user->assignRole('Admin');

)
