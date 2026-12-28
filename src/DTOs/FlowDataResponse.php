<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\FlowDataResponse\Categories;
use \InfobipSDK\Enums\FlowDataResponseStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FlowDataResponse extends DTO
{
    #[Required]
    public int $businessAccountId;

    #[Required]
    public Categories $categories;

    #[Required]
    public string $id;

    public Strings $initialScreens;

    #[Required]
    public string $name;

    #[Required]
    public FlowDataResponseStatus $status;
}
