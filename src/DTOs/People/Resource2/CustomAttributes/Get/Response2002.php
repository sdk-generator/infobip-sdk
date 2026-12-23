<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\CustomAttributes\Get;

use \InfobipSDK\Collections\CustomAttributesResponseCustomAttributes;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public CustomAttributesResponseCustomAttributes $customAttributes;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    #[ResponseOnly]
    public int $totalCount;
}
