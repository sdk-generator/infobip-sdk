<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{FlowDataResponseCategories, Strings};
use \InfobipSDK\Enums\Status2;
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
    public Status2 $status;
}
