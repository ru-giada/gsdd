<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Gia\Gsdd\Tests\PackageTestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

/* pest()->extend(TestCase::class)
 // ->use(RefreshDatabase::class)
    ->in('Feature'); */

# MODIFICO
pest()->extend(PackageTestCase::class)
 // ->use(RefreshDatabase::class)
    ->in(__DIR__);

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

/* expect()->extend('toBeOne', function () {
    return $this->toBe(1);
}); */

#Esecuzione comandi

use Gia\Gsdd\Console\Commands\MakeSpecBugfix;
use function PHPUnit\Framework\assertTrue;

it('can run the command successfully', function(){
     $this
        ->artisan(MakeSpecBugfix::class, ['name' => 'Test'])
        ->assertSuccessful();
});

use Gia\Gsdd\Console\Commands\MakeSpecFeature;

it('can run the command successfully', function(){
     $this
        ->artisan(MakeSpecFeature::class, ['name' => 'Test'])
        ->assertSuccessful();
});

use Gia\Gsdd\Console\Commands\MakeSpecRefactoring;

it('can run the command successfully', function(){
     $this
        ->artisan(MakeSpecRefactoring::class, ['name' => 'Test'])
        ->assertSuccessful();
});

#Avvenuta creazione del file (ripetere per gli altri comandi)
use Illuminate\Support\Facades\File;
it('create the spec when called', function (string $class) {
    $this->artisan(
        MakeSpecBugfix::class,
        ['name' => $filename],
    )->assertSuccessful();

    assertTrue(
        File::exists(
            path: app_path("DataObjects/$filename.md"),
        ),
    );
})->with('classes'); #rivedere

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}
