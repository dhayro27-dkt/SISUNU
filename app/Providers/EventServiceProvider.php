<?php

namespace App\Providers;

use App\Listeners\RenameBackupFile;
use App\Listeners\RenameBackupFileOnError;
use App\Models\Collection;
use App\Models\CollectionDetail;
use App\Models\Deposit;
use App\Models\LoginAttempt;
use App\Models\OpticSheet;
use App\Observers\CollectionDetailObserver;
use App\Observers\CollectionObserver;
use App\Observers\DepositObserver;
use App\Observers\OpticSheetObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Request;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Collection::observe(CollectionObserver::class);
        OpticSheet::observe(OpticSheetObserver::class);
        CollectionDetail::observe(CollectionDetailObserver::class);
        Deposit::observe(DepositObserver::class);

        Event::listen(Login::class, function (Login $event) {
            $user = $event->user;
            $ipAddress = request()->ip();
            $userAgent = request()->userAgent();
            $loginAt = now();
            $status = 'éxito';
    
            $user->loginLogs()->create([
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'login_at' => $loginAt,
                'status' => $status,
            ]);
    
            // Opcional: Registra la información en el registro de Laravel
            Log::info('Inicio de sesión exitoso: ' . $user->email . ' desde ' . $ipAddress);
        });

        Event::listen(Logout::class, function (Logout $event) {
            // Código para el manejo del evento de cierre de sesión
        });
    
        Event::listen(Failed::class, function (Failed $event) {
            $username = $event->credentials['username'] ?? '';
            $ipAddress = request()->ip();
            $userAgent = request()->userAgent();
            $loginAt = now();
            $status = 'fallido';
    
            DB::table('login_logs')->insert([
                'username' => $username,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'login_at' => $loginAt,
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            // Opcional: Registra la información en el registro de Laravel
            Log::info('Inicio de sesión fallido: ' . $username . ' desde ' . $ipAddress);
        });
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
