<?php 

return [

    'defaults' => [
        'guard' => 'employees',       // ✅ ค่าเริ่มต้นเป็น employees
        'passwords' => 'employees',
    ],

    'guards' => [
        'employees' => [
            'driver'   => 'session',
            'provider' => 'employees',
        ],
    ],

    'providers' => [
        'employees' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Employee::class, 
        ],
    ],

    'passwords' => [
        'employees' => [
            'provider' => 'employees',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
