<?php

use Illuminate\Foundation\Inspiring;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:make-admin {email}', function (string $email) {
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error('Não existe um utilizador com esse email.');

        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info('Permissões de administrador atribuídas.');

    return 0;
})->purpose('Promove um utilizador registado a administrador');
