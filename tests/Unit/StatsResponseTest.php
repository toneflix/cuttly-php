<?php

use ToneflixCode\CuttlyPhp\Builders\StatsResponse;

it('keeps nested stats sent as objects', function () {
    $stats = new StatsResponse(json_decode('{"clicks":3,"bots":{"bots":[]},"refs":{"ref":[]},"devices":{"dev":[]}}'));

    expect($stats->clicks)->toBe(3);
    expect($stats->bots)->toEqual((object) ['bots' => []]);
    expect($stats->refs)->toEqual((object) ['ref' => []]);
    expect($stats->devices)->toEqual((object) ['dev' => []]);
});

it('decodes nested stats sent as JSON strings', function () {
    $stats = new StatsResponse((object) ['bots' => '{"bots":[]}', 'devices' => '{"dev":[]}']);

    expect($stats->bots)->toEqual((object) ['bots' => []]);
    expect($stats->devices)->toEqual((object) ['dev' => []]);
});

it('keeps nested stats sent as plain strings', function () {
    $stats = new StatsResponse((object) ['bots' => 'none']);

    expect($stats->bots)->toBe('none');
    expect($stats->refs)->toBeNull();
});
