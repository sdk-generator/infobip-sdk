<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Subscriptions\Resource1\Profiles\ByProfileId\Put\NoIdProfileRequest;

use \InfobipSDK\Enums\Subscriptions\Resource1\Profiles\ByProfileId\Put\NoIdProfileRequestEnabledSSLProtocols;
use \TypedArray\TypedCollection;

final class EnabledSSLProtocols extends TypedCollection
{
    protected NoIdProfileRequestEnabledSSLProtocols $type;
}
