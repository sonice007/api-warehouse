<?php

use Illuminate\Support\Facades\Schedule;

// Forecasting Job - Runs monthly on the 1st at 2:00 AM
Schedule::job(new App\Jobs\ForecastingJob)->monthlyOn(1, '02:00');
