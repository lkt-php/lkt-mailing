<?php

namespace Lkt\Mailing;

use Lkt\Commander\Commander;
use Lkt\Mailing\Console\Commands\MailDeliveryCommand;
use Lkt\Phinx\PhinxConfigurator;
use function Lkt\Tools\Requiring\requireFiles;

requireFiles([
    __DIR__.'/Config/Schemas/*.php',
    __DIR__.'/functions.php',
]);

if (php_sapi_name() == 'cli') {
    PhinxConfigurator::addMigrationPath(__DIR__ . '/../database/migrations');

    Commander::register(new MailDeliveryCommand());
}