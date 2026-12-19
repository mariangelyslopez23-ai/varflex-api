<?php

return [
    'service_account_json' => env('GOOGLE_APPLICATION_CREDENTIALS', storage_path('app/google-service-account.json')),
    'drive_folder_id' => env('GOOGLE_DRIVE_FOLDER_ID'),
];