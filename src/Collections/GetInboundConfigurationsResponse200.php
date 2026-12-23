<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MoConfigurationResponse;
use \TypedArray\TypedCollection;

final class GetInboundConfigurationsResponse200 extends TypedCollection
{
    protected MoConfigurationResponse $type;
}
