<?php

namespace App\Providers;

use App\Database\PatientMySqlConnector;
use App\Models\ContactMessage;
use App\Models\Meeting;
use App\Support\Cv;
use App\Support\Social;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('db.connector.mysql', PatientMySqlConnector::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The unread messages for the bell, the side menu and the dashboard.
        View::composer(['admin.layout', 'admin.dashboard', 'admin.messages.*'], fn ($view) => $view->with([
            'inbox' => ContactMessage::unread()->latest()->latest('id')->take(4)->get(),
            'unread' => ContactMessage::unread()->count(),
        ]));
        View::composer('admin.layout', fn ($view) => $view->with('newCalls', Meeting::where('is_seen', false)->where('starts_at', '>', now())->count()));

        // Every view can ask whether a CV exists, so the Download CV buttons
        // can hide themselves when there is none.
        View::composer('*', function ($view) {
            static $request, $data;

            // One look per request: a page is made of many small views.
            if ($request !== request()) {
                $request = request();
                $data = [
                    // Guard the table check: migrations run before this table exists.
                    'hasCv' => Schema::hasTable('settings') && Cv::path() !== null,
                    'social' => Social::all(),
                ];
            }

            $view->with($data);
        });

        // @css('css/theme.css') — a stylesheet link stamped with the file's
        // mtime. Hostinger's CDN caches assets for 7 days, so without this a
        // deploy leaves visitors on the previous stylesheet until it expires.
        // Both directives resolve through App\Support\Asset, which adds the
        // cache-busting stamp and prefers the minified build when present.
        Blade::directive('js', function ($expression) {
            return "<?php echo '<script defer src=\"' . e(\App\Support\Asset::url({$expression})) . '\"></script>'; ?>";
        });

        // @styles('welcome') — inline critical CSS, async-load the bundle.
        Blade::directive('styles', function ($expression) {
            return "<?php echo \App\Support\Asset::pageStyles({$expression}); ?>";
        });

        Blade::directive('css', function ($expression) {
            return "<?php echo '<link rel=\"stylesheet\" href=\"' . e(\App\Support\Asset::url({$expression})) . '\">'; ?>";
        });
    }
}
