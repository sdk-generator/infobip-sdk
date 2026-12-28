<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MediaStreamConfigPage;

use \InfobipSDK\DTOs\{MediaStreamingConfigResponse, WebsocketEndpointConfigResponse};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    #[Discriminator('type', ['MEDIA_STREAMING' => MediaStreamingConfigResponse::class, 'WEBSOCKET_ENDPOINT' => WebsocketEndpointConfigResponse::class])]
    protected MediaStreamingConfigResponse|WebsocketEndpointConfigResponse $type;
}
