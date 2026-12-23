<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{ApplicationDestination2, EndpointDestination, UrlDestination};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class RouteResponseDestinations extends TypedCollection
{
    #[Discriminator('type', ['APPLICATION' => ApplicationDestination2::class, 'ENDPOINT' => EndpointDestination::class, 'URL' => UrlDestination::class])]
    protected ApplicationDestination2|EndpointDestination|UrlDestination $type;
}
