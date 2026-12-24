<?php

use ToneflixCode\CuttlyPhp\Cuttly;

beforeEach(function () {
    throttleLiveApi();

    $this->link = 'https://facebook.com/marxemi';
});

test('can shorten link', function () {
    retryWhenThrottled(function () {
        $cutly = new Cuttly();
        $create = $cutly->team()->noTitle()->public()->name('john' . rand())->shorten($this->link);
        $cutly->team()->delete($create->shortLink);

        expect($create->fullLink)->toBe($this->link);
    });
})->group('live');

/**
 * Test if links can be edited
 */
test('can edit link', function () {
    retryWhenThrottled(function () {
        $cutly = new Cuttly();
        $name = 'john' . rand();
        $create = $cutly->team()->noTitle()->public()->name('john' . rand())->shorten($this->link);
        $edit = $cutly->team()->noTitle()->name($name)->edit($create->shortLink);
        $cutly->team()->delete(explode('john', $create->shortLink)[0] . $name);

        expect($edit->status)->toBe(1);
    });
})->group('live');

/**
 * Test if links can be deleted 
 */
test('can delete link', function () {
    retryWhenThrottled(function () {
        $cutly = new Cuttly();
        $create = $cutly->team()->noTitle()->public()->name('john' . rand())->shorten($this->link);
        $delete = $cutly->team()->delete($create->shortLink);

        expect($delete->status)->toBe(1);
    });
})->group('live');

/**
 * Test if links stats can be aquired
 */
test('can get stats', function () {
    retryWhenThrottled(function () {
        $cutly = new Cuttly();
        $create = $cutly->team()->noTitle()->public()->name('john' . rand())->shorten($this->link);
        $stats = $cutly->team()->stats($create->shortLink);
        $cutly->team()->delete($create->shortLink);

        expect($stats->fullLink)->toBe($this->link);
        expect($stats->shortLink)->toBe($create->shortLink);
    });
})->group('live');