<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\StoredMoConfiguration;
use \TypedArray\TypedCollection;

final class MoConfigurationsConfigurations extends TypedCollection
{
    protected StoredMoConfiguration $type;
}
