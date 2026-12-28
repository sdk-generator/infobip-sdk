<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFlowRequest\Categories;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateFlowRequest extends DTO
{
    #[Required, Length(min: 1)]
    public Categories $categories;

    public string $cloneFlowId;

    #[Required, Length(min: 1, max: 200)]
    public string $name;
}
