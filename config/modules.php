<?php

return [
    'enabled' => array_filter(explode(',', env('APP_MODULES', 'all'))),
];
