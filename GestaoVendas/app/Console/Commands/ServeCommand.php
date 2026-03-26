<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand as LaravelServeCommand;
use Symfony\Component\Process\PhpExecutableFinder;

/**
 * On Windows, php -S passes the router script path on the command line; paths with
 * non-ASCII characters (e.g. user folder name) are mangled. Using a path relative
 * to the public/ cwd (ASCII-only) avoids the failure to open server.php.
 */
class ServeCommand extends LaravelServeCommand
{
    protected function serverCommand()
    {
        if (DIRECTORY_SEPARATOR === '\\' && file_exists(base_path('server.php'))) {
            return [
                (new PhpExecutableFinder)->find(false),
                '-S',
                $this->host().':'.$this->port(),
                '..'.DIRECTORY_SEPARATOR.'server.php',
            ];
        }

        return parent::serverCommand();
    }
}
