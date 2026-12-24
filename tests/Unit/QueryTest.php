<?php

use ToneflixCode\CuttlyPhp\Cuttly;

it('builds the query for a Regular API request from its options', function () {
    $request = (new Cuttly('key', 'team-key'))->regular()
        ->tag('news')
        ->source('https://example.com')
        ->unique(1)
        ->name('john')
        ->userDomain()
        ->noTitle()
        ->public();

    expect($request->query)->toBe([
        'tag' => 'news',
        'source' => 'https://example.com',
        'unique' => 1,
        'name' => 'john',
        'userDomain' => 1,
        'noTitle' => 1,
        'public' => 1,
    ]);
});

it('builds the query for a Team API request from its options', function () {
    $request = (new Cuttly('key', 'team-key'))->team()
        ->tag('news')
        ->source('https://example.com')
        ->title('Example')
        ->unique(1)
        ->domain('example.link')
        ->name('john')
        ->noTitle()
        ->public();

    expect($request->query)->toBe([
        'action' => 'shorten',
        'tag' => 'news',
        'source' => 'https://example.com',
        'title' => 'Example',
        'unique' => 1,
        'domain' => 'example.link',
        'name' => 'john',
        'noTitle' => 1,
        'public' => 1,
    ]);
});
