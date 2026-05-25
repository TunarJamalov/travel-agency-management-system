<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-project', function () {
    $this->info('Travel Agency Management System - Laravel portfolio project.');
});
