<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PrimaryButtonActionType;
use \SDKRuntime\Models\DTO;

final class PrimaryButtonAction extends DTO
{
    public string $resource;

    public PrimaryButtonActionType $type;
}
