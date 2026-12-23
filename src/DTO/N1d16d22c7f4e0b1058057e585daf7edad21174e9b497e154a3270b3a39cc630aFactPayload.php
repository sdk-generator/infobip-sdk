<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aFactPayload extends DTO
{
    #[Required]
    public string $key;

    public string $source;

    #[Required]
    public string $value;
}
