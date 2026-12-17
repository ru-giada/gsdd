<?php
    namespace Gia\Gsdd\Providers;

    use Illuminate\Support\ServiceProvider;
    use Gia\Gsdd\Console\Commands\MakeSpecBugfix;
    use Gia\Gsdd\Console\Commands\MakeSpecFeature;
    use Gia\Gsdd\Console\Commands\MakeSpecRefactoring;

    final class GsddServiceProvider extends ServiceProvider{
        public function boot(): void{
            if($this->app->runningInConsole()){
                $this->commands(
                    commands: [
                        MakeSpecBugfix::class,
                        MakeSpecFeature::class,
                        MakeSpecRefactoring::class,
                    ]
                );
            }
        }
    }
    