<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{Integers, Strings};
use \SDKRuntime\Models\DTO;

final class Claim extends DTO
{
    public Strings $path;

    public Integers $values;
}
