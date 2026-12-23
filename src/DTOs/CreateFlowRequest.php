<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFlowRequestCategories;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateFlowRequest extends DTO
{
    #[Required, Items(min: 1)]
    public CreateFlowRequestCategories $categories;

    public string $cloneFlowId;

    #[Required, Length(min: 1, max: 200)]
    public string $name;
}
