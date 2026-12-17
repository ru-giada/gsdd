<?php
    namespace Gia\Gssd\Tests;
    use Gia\Gsdd\Providers\GsddServiceProvider;
    use Orchestra\Testbench\TestCase;

    class PackageTestCase extends TestCase{
        protected function getPackageProviders($app): array{
            return[
                PackageServiceProvider::class,
            ];
        } 
    }
