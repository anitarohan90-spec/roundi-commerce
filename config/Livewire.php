<?php

return [
    'temporary_file_upload' => [
        'middleware' => ['throttle:60,1'],
    ],
];
