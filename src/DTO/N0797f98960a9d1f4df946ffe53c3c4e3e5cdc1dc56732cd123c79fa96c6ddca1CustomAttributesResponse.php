<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N0797f98960a9d1f4df946ffe53c3c4e3e5cdc1dc56732cd123c79fa96c6ddca1CustomAttributesResponseCustomAttributes;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N0797f98960a9d1f4df946ffe53c3c4e3e5cdc1dc56732cd123c79fa96c6ddca1CustomAttributesResponse extends DTO
{
    public N0797f98960a9d1f4df946ffe53c3c4e3e5cdc1dc56732cd123c79fa96c6ddca1CustomAttributesResponseCustomAttributes $customAttributes;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    #[ResponseOnly]
    public int $totalCount;
}
