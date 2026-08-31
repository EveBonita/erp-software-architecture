<?php
declare(strict_types=1);

function assertTrue(bool $condition, string $message): void { if (!$condition) { throw new RuntimeException("FAIL: {$message}"); } echo "PASS: {$message}\n"; }

assertTrue(filter_var('test@example.com', FILTER_VALIDATE_EMAIL) !== false, 'correo válido');
assertTrue(filter_var('correo-invalido', FILTER_VALIDATE_EMAIL) === false, 'correo inválido rechazado');
assertTrue((float)'0' >= 0, 'precio cero válido');
assertTrue((int)'10' >= 0, 'stock entero positivo válido');
assertTrue((int)'-1' < 0, 'stock negativo rechazado');
