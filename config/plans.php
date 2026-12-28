<?php

/*
|--------------------------------------------------------------------------
| Planes de StockPro (fuente única de verdad)
|--------------------------------------------------------------------------
| Nombres, precios y límites viven aquí para que el registro, la renovación,
| la aprobación de pagos y la gestión de usuarios usen siempre los mismos
| valores. Se unificarán con el modelo comercial definitivo en el Paso 2.
|
| max_cashiers : null = ilimitado.
| period_days  : null = sin vencimiento (licencia vitalicia).
*/

return [

    // Días de prueba gratuita al registrarse.
    'trial_days' => 14,

    // Plan que se asigna cuando el registro no trae un plan válido.
    'default' => 'pro',

    // Si es true, al reportar un pago el monto debe ser >= al precio del plan.
    // Se deja en false porque el formulario admite pagos en $ o en Bs.
    'validate_amount' => env('PLANS_VALIDATE_AMOUNT', false),

    // Equivalencias de nombres antiguos que pudieron guardarse en la BD.
    'aliases' => [
        'negocio pro' => 'pro',
        'lifetime'    => 'vitalicia',
    ],

    'plans' => [

        
        'starter' => [
            'name'         => 'Starter (Gratis)',
            'price'        => 0.00,
            'max_cashiers' => 0,
            'period_days'  => null,
        ],

        'emprendedor' => [
            'name'         => 'Emprendedor',
            'price'        => 15.00,
            'max_cashiers' => 1,
            'period_days'  => 30,
        ],

        'pro' => [
            'name'         => 'Negocio Pro',
            'price'        => 30.00,
            'max_cashiers' => 3,
            'period_days'  => 30,
        ],

        // DECISIÓN PENDIENTE: la landing muestra $350 y el registro/renovación $100.
        'vitalicia' => [
            'name'         => 'Licencia Vitalicia',
            'price'        => 100.00,
            'max_cashiers' => null,
            'period_days'  => null,
        ],
    ],
];
