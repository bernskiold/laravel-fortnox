<?php

use BernskioldMedia\Fortnox\Fortnox;
use BernskioldMedia\Fortnox\FortnoxClient;
use BernskioldMedia\Fortnox\Responses\ListResponse;
use BernskioldMedia\Fortnox\Tests\TestCase;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

uses(TestCase::class)->beforeEach(fn () => Http::preventStrayRequests())->in(__DIR__);

/**
 * Call it after Http::fake(), because the client keeps the fakes it starts with.
 */
function fortnox(): Fortnox
{
    return new Fortnox(new FortnoxClient('token', 'https://api.fortnox.se/3/'));
}

/**
 * Makes each call and checks that it sends the documented request and returns
 * what is in the answer. Then checks that no documented operation is left out.
 *
 * @param  string  $area  A file in tests/stubs/operations, which holds Fortnox's answer by operation.
 * @param  array<string, Closure(Fortnox, array): mixed>  $calls  By request, such as "GET /3/offers/7".
 */
function expectOperations(string $area, array $calls): void
{
    $answers = json_decode(file_get_contents(__DIR__."/stubs/operations/{$area}.json"), true);
    uksort($answers, fn (string $a, string $b) => substr_count($a, '{') <=> substr_count($b, '{'));
    $data = ['Record' => ['Name' => 'Åsa']];
    $covered = [];

    foreach ($calls as $request => $call) {
        [$method, $url] = explode(' ', $request);
        $operation = collect($answers)->keys()->first(fn (string $operation) => preg_match('#^'.preg_replace('/\\\\{.+?\\\\}/', '[^/]+', preg_quote($operation, '#')).'$#', strtok($request, '?')) === 1);
        expect($operation)->not->toBeNull("Fortnox does not document {$request}");
        $covered[] = $operation;
        $answer = $answers[$operation];

        config()->set('fortnox.version', str_contains($operation, '-v2') ? '2' : '1');
        Http::swap(new Factory());
        Http::fake(['*' => Http::response(is_int($answer) ? (string) $answer : $answer, $answer === null ? 204 : 200)]);
        $result = $call(fortnox(), $data);

        expect(Http::recorded())->toHaveCount(1, $request);
        $sent = Http::recorded()[0][0];
        expect($sent->method().' '.str_replace('https://api.fortnox.se', '', $sent->url()))->toBe($request);

        if ((new ReflectionFunction($call))->getNumberOfParameters() === 2) {
            expect($sent->data())->toBe($data, $request);
        }

        match (true) {
            $answer === null => expect($result)->toBeIn([true, null], $request),
            is_int($answer) => expect($result)->toBeIn([$answer, (bool) $answer], $request),
            is_string($answer) => expect($result)->toBe($answer, $request),
            $result instanceof ListResponse, $result instanceof Collection => expect(collect($result instanceof ListResponse ? $result->get() : $result)->map(fn (mixed $item) => $item->Sample ?? $item)->all())->toBeIn([[true], ['Sample']], $request),
            $method === 'DELETE' => expect($result)->toBeTrue($request),
            // Some older methods return the record inside its key.
            default => expect($result->Sample ?? current((array) $result)->Sample ?? null)->toBeTrue($request),
        };
    }

    expect(array_values(array_diff(array_keys($answers), $covered)))->toBe([]);
}
