<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumbersResponseNumbers;
use \SDKRuntime\Models\DTO;

final class NumbersResponse extends DTO
{
    public int $numberCount;

    public NumbersResponseNumbers $numbers;
}
