<?php

return [
    // SleekDB document store (one JSON file per document). Must stay outside public/.
    'path' => env('NOSQL_PATH', storage_path('app/nosql')),
];
