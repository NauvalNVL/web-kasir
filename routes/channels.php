<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Public channel for customer display - no authentication required
Broadcast::channel('terminal.{id}', function ($id) {
    return true;
});
