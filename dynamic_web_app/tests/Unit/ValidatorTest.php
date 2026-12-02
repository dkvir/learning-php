<?php

it('validates a string', function () {
    // expect($result)->toBe(true) same as :
    expect(\Core\Validator::string('foobar'))->toBeTrue();
    expect(\Core\Validator::string(''))->toBeFalse();
});


it('validates a string with a minimum length', function () {
    expect(\Core\Validator::string('foobar', 20))->toBeFalse();
});


it('validates an email', function () {
    expect(\Core\Validator::email('foobar'))->toBeFalse();
    expect(\Core\Validator::email('foobar@example.com'))->toBeTrue();
});