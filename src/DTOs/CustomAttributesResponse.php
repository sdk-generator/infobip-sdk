<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IamCustomAttributeArray;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class CustomAttributesResponse extends DTO
{
    public IamCustomAttributeArray $customAttributes;

    #[Format('int32')]
    public int $limit;

    public string $orderBy;

    #[Format('int32')]
    public int $page;

    #[ResponseOnly]
    public int $totalCount;
}
