<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Resource2\CustomAttributes\Get;

use \InfobipSDK\Collections\IamCustomAttributeArray;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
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
