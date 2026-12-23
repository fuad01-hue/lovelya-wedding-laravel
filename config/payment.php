<?php

return [
    'dummy_enabled' => filter_var(env('PAYMENT_DUMMY_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
];
