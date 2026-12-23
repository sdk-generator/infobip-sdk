<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19FlowDataResponseCategories, Strings
};
use \InfobipSDK\Enums\Status;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"initialScreens":{"uniqueItems":true}}}')]
final class N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19FlowDataResponse extends DTO
{
    #[Required]
    public int $businessAccountId;

    #[Required]
    public N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19FlowDataResponseCategories $categories;

    #[Required]
    public string $id;

    public Strings $initialScreens;

    #[Required]
    public string $name;

    #[Required]
    public Status $status;
}
