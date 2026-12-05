<?php

namespace Otatechie\Kinetics;

use Filament\Support\Assets\Font;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;
use Otatechie\Kinetics\Commands\InstallCommand;

class KineticsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'kinetics');

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);
        }

        // For the Appearance page: php artisan vendor:publish --tag=kinetics-migrations
        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'kinetics-migrations');

        // Published to public/ by `php artisan filament:assets`.
        FilamentAsset::register([
            Font::make('open-runde', __DIR__.'/../resources/fonts/open-runde'),
        ], 'otatechie/filament-kinetics');

        // On a panel whose theme imports Kinetics but that has no plugin, the
        // colours arrive without the layout, font and icons. Say so, since
        // the plugin's own checks aren't there to. Panels without Kinetics'
        // CSS leave the variable empty and stay quiet.
        FilamentView::registerRenderHook(
            PanelsRenderHook::SCRIPTS_AFTER,
            function (): HtmlString {
                if (filament()->getCurrentPanel()?->hasPlugin('kinetics')) {
                    return new HtmlString('');
                }

                $nonce = Vite::cspNonce();
                $attr = filled($nonce) ? ' nonce="'.e($nonce).'"' : '';

                return new HtmlString(<<<HTML
                    <script{$attr}>
                        (() => {
                            if (getComputedStyle(document.body).getPropertyValue('--kinetics-layer-order').trim() !== '') {
                                console.warn("Kinetics: the theme CSS is loaded, but KineticsPlugin isn't on this panel, so it has Filament's layout, font and icons. Add ->plugin(KineticsPlugin::make()) to the panel provider: https://github.com/otatechie/filament-kinetics/blob/main/docs/troubleshooting.md")
                            }
                        })()
                    </script>
                    HTML);
            },
        );
    }
}
