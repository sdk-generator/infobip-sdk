<?php

declare(strict_types=1);

namespace SdkTests;

use \GuzzleHttp\Psr7\Response;
use \InfobipSDK\Api\Ccaas\Resource1\WorkingHoursApi;
use \InfobipSDK\DTOs\{WorkingHoursApiRequest, WorkWeek};
use \InfobipSDK\Path\Ccaas\Resource1\WorkingHours\ById as WorkingHoursPath;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\{RequestInterface, ResponseInterface};
use \SDKClient\Authentication\{ApiKey, Security};
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;
use \SDKRuntime\Models\ValidationException;

final class WorkingHoursTest extends TestCase
{
    public function testTheContractWeekSurvivesAllThreeWritesAndTheirResponses(): void
    {
        $spec = json_decode(file_get_contents(__DIR__ . '/../contract/infobip.json'), false, flags: JSON_THROW_ON_ERROR);
        $route = '/ccaas/1/working-hours';
        $post = $spec->paths->$route->post;
        $reference = $post->requestBody->content->{'application/json'}->schema->{'$ref'};
        $example = $spec->components->schemas->{basename($reference)}->example;
        $answer = $post->responses->{'200'}->content->{'application/json'}->examples->{'Successful response'}->value;
        $body = WorkingHoursApiRequest::hydrate($example);
        $body->workWeek->MONDAY->startTime = 480;
        $body->workWeek->SUNDAY->enabled = false;
        $example->workWeek->MONDAY->startTime = 480;
        $example->workWeek->SUNDAY->enabled = false;

        $transport = new class(json_encode($answer, JSON_THROW_ON_ERROR)) implements Transport {
            /** @var list<RequestInterface> */
            public array $requests = [];

            public function __construct(private string $json) {}

            public function send(RequestInterface $request, bool $stream = false): ResponseInterface
            {
                $this->requests[] = $request;
                return new Response(200, ['Content-Type' => 'application/json'], $this->json);
            }
        };
        $connector = new Connector(
            'https://infobip.test',
            http_errors: true,
            transport: $transport,
            security: new Security(['APIKeyHeader' => ApiKey::header('Authorization', 'App test-key')]),
        );
        $path = new WorkingHoursPath(['id' => $answer->id]);
        $results = [
            WorkingHoursApi::post($body, $connector),
            WorkingHoursApi::patchById($path, $body, $connector),
            WorkingHoursApi::putById($path, $body, $connector),
        ];

        self::assertCount(3, $transport->requests);
        foreach (['POST', 'PATCH', 'PUT'] as $i => $method) {
            $request = $transport->requests[$i];
            self::assertSame($method, $request->getMethod());
            self::assertSame($i ? "$route/$answer->id" : $route, $request->getRequestTarget());
            self::assertEquals($example, json_decode((string) $request->getBody(), false, flags: JSON_THROW_ON_ERROR));
            self::assertInstanceOf(WorkWeek::class, $results[$i]->workWeek);
            self::assertEquals($answer->workWeek, $results[$i]->workWeek->payload());
        }
    }

    public function testMissingDayFailsBeforeSending(): void
    {
        $this->expectException(ValidationException::class);
        (new WorkWeek())->payload();
    }
}
