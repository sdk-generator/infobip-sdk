<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class LineItem extends DTO
{
    public string $amount;

    public string $label;

    public string $type;
}
