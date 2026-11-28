# Group 9 - Laravel version: where each file goes

Unzip this folder INSIDE ~/group9Laravel (it already has the same folder names, so files land in the right place).

app/Http/Controllers/AuthController.php        login, logout, register, activate, forgot

app/Http/Controllers/DashboardController.php   dashboard + pagination (5 per page)

app/Http/Controllers/PasswordController.php    change password

app/Mail/ActivationMail.php                    activation email

app/Mail/NewPasswordMail.php                   forgot-password email

app/Models/User.php                            (replaces the default User model)

database/migrations/2026_11_28_000000_modify_users_table_for_group9.php

database/seeders/UserSeeder.php                teacher + 7 sample users

database/seeders/DatabaseSeeder.php            (replaces the default one)

resources/views/layouts/app.blade.php

resources/views/login.blade.php                (was index.html)

resources/views/register.blade.php

resources/views/forgot.blade.php

resources/views/activate.blade.php

resources/views/dashboard.blade.php

resources/views/change_password.blade.php

resources/views/emails/activation.blade.php

resources/views/emails/new-password.blade.php

routes/web.php                                 (replaces the default routes file)
public/css/style.css

public/js/*.js




