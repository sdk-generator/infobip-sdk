<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RouteResponse;

use \InfobipSDK\DTOs\{EndpointDestination, UrlDestination};
use \InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get\ApplicationDestination;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Destinations extends TypedCollection
{
    #[Discriminator('type', ['APPLICATION' => ApplicationDestination::class, 'ENDPOINT' => EndpointDestination::class, 'URL' => UrlDestination::class])]
    protected ApplicationDestination|EndpointDestination|UrlDestination $type;
}
