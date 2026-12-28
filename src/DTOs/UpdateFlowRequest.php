<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateFlowRequest\Categories;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UpdateFlowRequest extends DTO
{
    public Categories $categories;

    #[Length(min: 1, max: 200)]
    public string $name;
}
