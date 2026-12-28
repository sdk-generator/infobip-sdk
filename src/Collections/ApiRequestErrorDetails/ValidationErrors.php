<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ApiRequestErrorDetails;

use \InfobipSDK\Collections\Strings;
use \TypedArray\TypedMap;

final class ValidationErrors extends TypedMap
{
    protected Strings $type;
}
