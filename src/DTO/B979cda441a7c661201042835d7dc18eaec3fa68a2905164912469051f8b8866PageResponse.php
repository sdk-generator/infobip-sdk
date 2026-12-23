<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866PageResponseElements;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866PageResponse extends DTO
{
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866PageResponseElements $elements;

    public int $total;

    #[Format('int32')]
    public int $totalPages;
}
