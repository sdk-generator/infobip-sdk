<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\{
    AuthenticatedSipTrunkResponse, ProviderSipTrunkResponse, RegisteredSipTrunkResponse, StaticSipTrunkResponse
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class SipTrunkPageResults extends TypedCollection
{
    #[Discriminator('type', ['AUTHENTICATED' => AuthenticatedSipTrunkResponse::class, 'PROVIDER' => ProviderSipTrunkResponse::class, 'REGISTERED' => RegisteredSipTrunkResponse::class, 'STATIC' => StaticSipTrunkResponse::class])]
    protected AuthenticatedSipTrunkResponse|ProviderSipTrunkResponse|RegisteredSipTrunkResponse|StaticSipTrunkResponse $type;
}
