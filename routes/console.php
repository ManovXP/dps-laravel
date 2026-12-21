<?php
use Illuminate\Support\Facades\Schedule;
Schedule::command('dps:backup')->daily();
