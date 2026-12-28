<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get;

use \InfobipSDK\DTOs\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get\ActionResponse;
use \TypedArray\TypedCollection;

final class ActionResponseArray extends TypedCollection
{
    protected ActionResponse $type;
}
