<?php

namespace BernskioldMedia\Fortnox;

use GuzzleHttp\Psr7\MultipartStream;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Endpoints are relative to the base URL, such as "customers/1". The ones that
 * start with "/api/" are relative to its host, because Fortnox keeps its newer
 * APIs outside "/3/".
 */
class FortnoxClient
{
    public PendingRequest $request;

    public function __construct(
        private string $accessToken,
        private string $baseUrl
    ) {
        $this->request = Http::acceptJson()
            ->asJson()
            ->withToken($this->accessToken)
            ->baseUrl($this->baseUrl);
    }

    public function get(string $endpoint, array $query = []): object|array|null
    {
        return $this->send('GET', $endpoint, $query)->object();
    }

    /**
     * The answer as it is, for files such as PDF and SIE.
     */
    public function contents(string $endpoint, array $query = []): string
    {
        return $this->send('GET', $endpoint, $query)->body();
    }

    /**
     * Null when Fortnox answers without content.
     */
    public function post(string $endpoint, array $data = [], array $query = []): object|array|null
    {
        return $this->send('POST', $endpoint, $query, ['json' => $data])->object();
    }

    /**
     * Null when Fortnox answers without content.
     */
    public function put(string $endpoint, array|string $data = [], array $query = [], array $headers = []): object|array|null
    {
        return $this->send('PUT', $endpoint, $query, ['json' => $data], $headers)->object();
    }

    /**
     * Null when Fortnox answers without content.
     */
    public function patch(string $endpoint, array $data = [], array $query = [], array $headers = []): object|array|null
    {
        return $this->send('PATCH', $endpoint, $query, ['json' => $data], $headers)->object();
    }

    public function delete(string $endpoint, array $data = [], array $query = []): bool
    {
        return $this->send('DELETE', $endpoint, $query, $data === [] ? [] : ['json' => $data])->successful();
    }

    /**
     * Sends a file as the form field "file", together with any other fields.
     *
     * @param  array<string, string>  $fields
     */
    public function upload(string $endpoint, string $contents, string $filename, array $query = [], array $fields = [], string $method = 'POST'): object|array|null
    {
        $parts = [['name' => 'file', 'contents' => $contents, 'filename' => $filename]];

        foreach ($fields as $name => $value) {
            $parts[] = ['name' => $name, 'contents' => $value];
        }

        $form = new MultipartStream($parts);

        // Laravel's attach() would keep the JSON content type set above.
        return (clone $this->request)
            ->withBody((string) $form, 'multipart/form-data; boundary='.$form->getBoundary())
            ->send($method, $this->url($endpoint, $query))
            ->throw()
            ->object();
    }

    /**
     * The whole response, for its headers or for an endpoint without a resource.
     *
     * @param  array<string, mixed>  $options  Guzzle options, such as "json".
     */
    public function send(string $method, string $endpoint, array $query = [], array $options = [], array $headers = []): Response
    {
        return (clone $this->request)
            ->replaceHeaders($headers)
            ->send($method, $this->url($endpoint, $query), $options)
            ->throw();
    }

    /**
     * Fortnox reads a list as the same parameter repeated, without brackets.
     */
    private function url(string $endpoint, array $query): string
    {
        if (str_starts_with($endpoint, '/api/')) {
            $endpoint = preg_replace('#^(https?://[^/]+).*$#', '$1', $this->baseUrl).$endpoint;
        }

        $asText = fn (mixed $value): mixed => is_bool($value) ? ($value ? 'true' : 'false') : $value;
        $query = Query::build(array_map(
            fn (mixed $value): mixed => is_array($value) ? array_map($asText, $value) : $asText($value),
            array_filter($query, fn (mixed $value): bool => $value !== null),
        ));

        return $query === '' ? $endpoint : $endpoint.(Str::contains($endpoint, '?') ? '&' : '?').$query;
    }
}
