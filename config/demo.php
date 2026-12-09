<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Live Demo Reset
    |--------------------------------------------------------------------------
    |
    | Enable this only on a disposable demo environment. The demo:reset command
    | deletes every account, article and inquiry before seeding them again.
    |
    */

    'reset_enabled' => (bool) env('DEMO_RESET_ENABLED', false),

];
