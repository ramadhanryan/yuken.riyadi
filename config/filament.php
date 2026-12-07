<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    |
    | The branding for your Filament admin panel. You can customize the logo,
    | brand name, and colors. You can also set the favicon for the panel.
    |
    */

    'brand_name' => 'Yuken CMS',

    'brand_logo' => env('FILAMENT_BRAND_LOGO', 'images/smc-logo.png'),

    'favicon' => env('FILAMENT_FAVICON', null),

    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    |
    | Here you can configure the authentication guards and password reset
    | options for your Filament admin panel.
    |
    */

    'auth' => [

        'guard' => 'web',

        'passwords' => 'users',

    ],

    /*
    |--------------------------------------------------------------------------
    | Resources
    |--------------------------------------------------------------------------
    |
    | This panel will automatically discover and register your Filament
    | resources. You can also register them manually if you wish.
    |
    */

    'resources' => [

        // 'App\\Filament\\Resources\\ProductResource::class',

        // 'App\\Filament\\Resources\\ProductCategoryResource::class',

        // 'App\\Filament\\Resources\\ApplicationResource::class',

        // 'App\\Filament\\Resources\\ProductVariantResource::class',

    ],

    /*
    |--------------------------------------------------------------------------
    | Pages
    |--------------------------------------------------------------------------
    |
    | This panel will automatically discover and register your Filament
    | pages. You can also register them manually if you wish.
    |
    */

    'pages' => [

        // 'App\\Filament\\Pages\\Dashboard::class',

    ],

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    |
    | This panel will automatically discover and register your Filament
    | widgets. You can also register them manually if you wish.
    |
    */

    'widgets' => [

        // 'App\\Filament\\Widgets\\RecentProducts::class',

        // 'App\\Filament\\Widgets\\RecentApplications::class',

    ],

    /*
    |--------------------------------------------------------------------------
    | Panels
    |--------------------------------------------------------------------------
    |
    | If you have multiple panels, you can configure them here.
    |
    */

    'panels' => [

        // 'App\\Filament\\Panels\\CustomPanel::class',

    ],

];