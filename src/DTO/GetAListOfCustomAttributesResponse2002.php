<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CustomAttributesResponseCustomAttributes;
use \SDKRuntime\Attributes\{Format, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class GetAListOfCustomAttributesResponse2002 extends DTO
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
