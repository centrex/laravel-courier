<?php

declare(strict_types = 1);

afterEach(function () {
    putenv('REDX_SANDBOX');
    putenv('REDX_SANDBOX_TOKEN');
    putenv('REDX_API_ACCESS_TOKEN');
});

it('picks the redx token that matches REDX_SANDBOX', function (string $sandbox, string $token) {
    putenv("REDX_SANDBOX={$sandbox}");
    putenv('REDX_SANDBOX_TOKEN=sandbox-token');
    putenv('REDX_API_ACCESS_TOKEN=live-token');

    $config = require __DIR__ . '/../config/config.php';

    expect($config['redx']['api_access_token'])->toBe($token);
})->with([
    'sandbox' => ['true', 'sandbox-token'],
    'live'    => ['false', 'live-token'],
]);
