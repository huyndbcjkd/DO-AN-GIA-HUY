<?php

namespace App;

use Illuminate\Foundation\Application as LaravelApplication;

class Application extends LaravelApplication
{
    /**
     * Get the path to the application "app" directory.
     *
     * @param  string|null  $path
     * @return string
     */
    public function path($path = '')
    {
        $appPath = $this['path'];

        return $appPath . ($path ? DIRECTORY_SEPARATOR . $path : $path);
    }
}
