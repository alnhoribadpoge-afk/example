<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ConfigServiceProvider extends ServiceProvider
{
    /**
     * Register the config repository into the container.
     */
    public function register(): void
    {
        $this->app->singleton('config', function ($app) {
            return new \Illuminate\Config\Repository(
                $this->loadConfigurationFiles($app)
            );
        });
    }

    /**
     * Load all the configuration files.
     */
    protected function loadConfigurationFiles($app)
    {
        $files = [];
        $configPath = $app->basePath('config');

        if (is_dir($configPath)) {
            $files = array_merge(
                $files,
                $this->getConfigFiles($configPath)
            );
        }

        return $files;
    }

    /**
     * Get all the configuration files from the config directory.
     */
    protected function getConfigFiles($path)
    {
        $configs = [];

        foreach (glob($path . '/*.php') as $file) {
            $key = basename($file, '.php');
            $configs[$key] = require $file;
        }

        return $configs;
    }
}
