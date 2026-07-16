<?php

use Illuminate\Support\Facades\Schedule;
use Src\Infrastructure\Notification\Queue\ProcessRetriesJob;

Schedule::job(new ProcessRetriesJob)->everyMinute();
