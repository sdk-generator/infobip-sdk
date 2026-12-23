<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N6ac22f6f3346b6db1d4c8464d58b1329c30df516bb4206699a93fd8658df38c7TrustedMsisdnRequest extends DTO
{
    #[Required]
    public Strings $phoneNumbers;
}
