<?php

namespace App\Providers;

use App\Models\Produto;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void
    {
        Gate::define('admin', fn (User $user) => $user->is_admin);

        View::composer([
            'home',
            'produtos.index',
            'produtos.show',
            'categorias.index',
            'categorias.show',
            'carrinho.index',
            'contacto.index',
        ], function ($view) {
            $view->with('destaque', Produto::aprovados()->where('stock', '>', 0)->with('categoria')->inRandomOrder()->first());
        });
    }
}
