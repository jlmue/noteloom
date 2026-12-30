<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    $this->logDirectory = storage_path('framework/testing/logs-'.uniqid());

    foreach (config()->array('logging.channels.levels.channels') as $channel) {
        $level = config()->string("logging.channels.{$channel}.level");
        config()->set("logging.channels.{$channel}.path", "{$this->logDirectory}/{$level}.log");
    }
});

afterEach(function () {
    File::deleteDirectory($this->logDirectory);
});

it('writes each record only to the file of its own level', function () {
    Log::channel('levels')->error('The payment failed.');
    Log::channel('levels')->warning('The disk is nearly full.');

    expect(File::get("{$this->logDirectory}/error.log"))
        ->toContain('The payment failed.')
        ->not->toContain('The disk is nearly full.')
        ->and(File::get("{$this->logDirectory}/warning.log"))
        ->toContain('The disk is nearly full.')
        ->not->toContain('The payment failed.')
        ->and(File::files($this->logDirectory))->toHaveCount(2);
});

it('has a file for every level from debug to emergency', function () {
    foreach (['debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'] as $level) {
        Log::channel('levels')->log($level, "A {$level} record.");

        expect(File::get("{$this->logDirectory}/{$level}.log"))->toContain("A {$level} record.");
    }
});

it('writes to the level files through the default stack', function () {
    expect(config('logging.channels.stack.channels'))->toContain('levels');
});
