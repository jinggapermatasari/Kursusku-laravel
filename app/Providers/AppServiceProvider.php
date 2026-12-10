<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Observers\AuditObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Course::observe(AuditObserver::class);

        Participant::observe(AuditObserver::class);

        Enrollment::observe(AuditObserver::class);
    }
}
