protected $middlewareAliases = [
    // ...
    'admin' => \App\Http\Middleware\IsAdmin::class,
];

->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin.pin' => \App\Http\Middleware\CheckAdminPin::class,
    ]);
})