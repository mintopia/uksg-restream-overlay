<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('overlay', function ($user, $id) {
    return true;
});
