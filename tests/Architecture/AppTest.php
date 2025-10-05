<?php

declare(strict_types=1);

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Routing\Controller;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\Component;

beforeEach()->group('arch', 'architecture');

arch('app')
    ->expect('App')
    ->toUseStrictTypes()
    ->ignoring('App\Console\Commands\Helpers');

arch('commands')
    ->expect('App\Console\Commands')
    ->toBeClasses()
    ->ignoring('App\Console\Commands\Helpers')
    ->toExtend(Command::class);

arch('events')
    ->expect('App\Events')
    ->toBeClasses();

arch('controllers')
    ->expect('App\Http\Controllers')
    ->toBeClasses()
    ->toExtend(Controller::class);

arch('middleware')
    ->expect('App\Http\Middleware')
    ->toBeClasses();

arch('requests')
    ->expect('App\Http\Requests')
    ->toBeClasses()
    ->toExtend(FormRequest::class);

arch('listeners')
    ->expect('App\Listeners')
    ->toBeClasses();

arch('models')
    ->expect('App\Models')
    ->toBeClasses()
    ->toExtend(Model::class);

arch('providers')
    ->expect('App\Providers')
    ->toBeClasses()
    ->toExtend(ServiceProvider::class);

arch('view components')
    ->expect('App\View\Components')
    ->toBeClasses()
    ->toExtend(Component::class);

arch('enums')
    ->expect('App\Enums')
    ->toBeEnums();

arch('jobs')
    ->expect('App\Jobs')
    ->toBeClasses();

arch('mails')
    ->expect('App\Mail')
    ->toBeClasses();

arch('notifications')
    ->expect('App\Notifications')
    ->toBeClasses();

arch('policies')
    ->expect('App\Policies')
    ->toBeClasses();

arch('resources')
    ->expect('App\Http\Resources')
    ->toBeClasses();

arch('rules')
    ->expect('App\Rules')
    ->toBeClasses();

arch('services')
    ->expect('App\Services')
    ->toBeClasses();

arch('exceptions')
    ->expect('App\Exceptions')
    ->toBeClasses();

arch('app tests')
    ->expect('tests')
    ->toUseStrictTypes();
