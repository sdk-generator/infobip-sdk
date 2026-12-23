<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"destinations":{"uniqueItems":true}}}')]
final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aPerson extends DTO
{
    #[Required]
    public Strings $destinations;

    public int $personId;
}
