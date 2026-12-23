<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{FlowDataResponseCategories, Strings};
use \InfobipSDK\Enums\FlowDataResponseStatus;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"initialScreens":{"uniqueItems":true}}}')]
final class FlowDataResponse extends DTO
{
    #[Required]
    public int $businessAccountId;

    #[Required]
    public FlowDataResponseCategories $categories;

    #[Required]
    public string $id;

    public Strings $initialScreens;

    #[Required]
    public string $name;

    #[Required]
    public FlowDataResponseStatus $status;
}
