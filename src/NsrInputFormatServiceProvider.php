<?php

namespace Niths\NsrInputFormat;

use Illuminate\Support\ServiceProvider;

class NsrInputFormatServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(NsrInputFormat::class, function () {
            return new NsrInputFormat();
        });
    }

    public function boot()
    {
    }
}
