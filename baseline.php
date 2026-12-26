<?php

declare(strict_types=1);

$ignoreErrors = [];
$ignoreErrors[] = [
    'message' => '#^Short ternary operator is not allowed\\. Use null coalesce operator if applicable or consider using long ternary\\.$#',
    'identifier' => 'ternary.shortNotAllowed',
];
$ignoreErrors[] = [
    'message' => '#^Unsafe usage of new static\\(\\)\\.$#',
    'identifier' => 'new.static',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
