<?php

namespace App\Providers;

use App\Support\SafeIgnitionSolutionProviderRepository;
use Facade\IgnitionContracts\SolutionProviderRepository as SolutionProviderRepositoryContract;
use League\Flysystem\Filesystem;
use League\Flysystem\Sftp\SftpAdapter;
use Illuminate\Support\Facades\View;
use App\Models\Settings;
use App\Models\SettingsCont;
use App\Models\TermsPrivacy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage as FacadesStorage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(SolutionProviderRepositoryContract::class, function () {
            $reflection = new \ReflectionClass(\Facade\Ignition\IgnitionServiceProvider::class);
            $method = $reflection->getMethod('getDefaultSolutions');
            $method->setAccessible(true);
            $provider = $reflection->newInstanceWithoutConstructor();

            return new SafeIgnitionSolutionProviderRepository($method->invoke($provider));
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        FacadesStorage::extend('sftp', function ($app, $config) {
            return new Filesystem(new SftpAdapter($config));
        });

        Paginator::useBootstrap();

        // Sharing settings with all view
        $settings = Settings::where('id', '1')->first();
        $terms =  TermsPrivacy::find(1);
        $moreset =  SettingsCont::find(1);

        View::share('settings', $settings);
        View::share('terms', $terms);
        View::share('moresettings', $moreset);
        View::share('mod', optional($settings)->modules);
    }
}
