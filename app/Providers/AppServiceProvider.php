<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
  public function boot()
    {
        Blade::directive('agendaDate', function ($expression) {
            return "<?php echo \App\Helpers\AgendaHelper::formatDate($expression); ?>";
        });

        Blade::directive('agendaStatus', function ($expression) {
            return "<?php echo \App\Helpers\AgendaHelper::statusBadge($expression); ?>";
        });
    }
}
