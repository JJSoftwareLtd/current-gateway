<?php

namespace JJSoftwareLtd\CurrentGateway\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use JJSoftwareLtd\CurrentGateway\Facades\CurrentGateway;

class CurrentGatewayTest extends TestCase
{
    public function test_get_authenticates_and_defaults_to_a_hundred_results(): void
    {
        config(['current-gateway.subdomain' => 'example', 'current-gateway.key' => 'test-key']);
        Http::fake(['*' => Http::response(['members' => []])]);

        $this->assertSame(['members' => []], CurrentGateway::get('members', ['page' => 2]));
        Http::assertSent(fn (Request $request) => $request->method() === 'GET'
            && str_starts_with($request->url(), 'https://api.current-rms.com/api/v1/members?')
            && $request->hasHeader('X-SUBDOMAIN', 'example')
            && $request->hasHeader('X-AUTH-TOKEN', 'test-key')
            && (int) $request['per_page'] === 100 && (int) $request['page'] === 2);
    }

    public function test_pagination_checks_the_last_page(): void
    {
        $meta = ['per_page' => 25, 'total_row_count' => 50];
        $this->assertTrue(CurrentGateway::beforeLastPage($meta + ['page' => 1]));
        $this->assertFalse(CurrentGateway::beforeLastPage($meta + ['page' => 2]));
    }

    public function test_http_errors_throw_by_default(): void
    {
        Http::fake(['*' => Http::response([], 429)]);
        $this->expectException(RequestException::class);
        CurrentGateway::get('opportunities');
    }
}
