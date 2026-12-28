<?php

declare(strict_types=1);

namespace SdkTests;

use GuzzleHttp\Psr7\Response;
use \InfobipSDK\Api\Calls\Resource1\FilesApi;
use \InfobipSDK\Api\Voice\Ivr\Resource1\UploadsApi;
use \InfobipSDK\Api\Voice\Masking\Resource1\UploadApi;
use InfobipSDK\DTOs\Calls\Resource1\Files\Post;
use InfobipSDK\Voice\Ivr\Resource1\Uploads;
use InfobipSDK\Voice\Masking\Resource1\Upload;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\{RequestInterface, ResponseInterface};
use SDKClient\Authentication\{ApiKey, Security};
use SDKClient\Transport\Transport;
use SDKRuntime\Connector;

final class CallsFilesMigrationTest extends TestCase
{
    public function testTheDocumentedSuccessorsListAndUploadAudioFiles(): void
    {
        $transport = new class implements Transport {
            /** @var list<RequestInterface> */
            public array $requests = [];

            public function send(RequestInterface $request, bool $stream = false): ResponseInterface
            {
                $this->requests[] = $request;
                $json = $request->getMethod() === 'GET'
                    ? '{"results":[]}'
                    : '{"name":"greeting.wav","fileFormat":"WAV"}';

                return new Response(200, ['Content-Type' => 'application/json'], $json);
            }
        };
        $connector = new Connector(
            'https://infobip.test',
            http_errors: true,
            transport: $transport,
            security: new Security(['APIKeyHeader' => ApiKey::header('Authorization', 'App test-key')]),
        );

        self::assertCount(0, FilesApi::get(connector: $connector)->results);
        $body = new Post();
        $body->file = 'audio fixture';
        self::assertSame('greeting.wav', FilesApi::post($body, connector: $connector)->name);

        self::assertCount(2, $transport->requests);
        foreach (['GET', 'POST'] as $index => $method) {
            $request = $transport->requests[$index];
            self::assertSame($method, $request->getMethod());
            self::assertSame('/calls/1/files', $request->getRequestTarget());
        }
        self::assertStringContainsString('name="file"', (string) $transport->requests[1]->getBody());
    }

    public function testRetiredVoiceUploadsAreAbsentFromBothApiSurfaces(): void
    {
        foreach ([Uploads::class, Upload::class, UploadsApi::class, UploadApi::class] as $class) {
            self::assertFalse(class_exists($class), $class);
        }
    }
}
