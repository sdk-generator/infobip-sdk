<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NoIdProfileRequest;

use \InfobipSDK\Enums\NoIdProfileRequestEnabledSSLProtocols;
use \TypedArray\TypedCollection;

final class EnabledSSLProtocols extends TypedCollection
{
    protected NoIdProfileRequestEnabledSSLProtocols $type;
}
