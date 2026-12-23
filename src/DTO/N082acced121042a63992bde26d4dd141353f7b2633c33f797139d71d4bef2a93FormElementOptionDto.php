<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93FormElementOptionDto extends DTO
{
    public StringMap $additionalConfiguration;

    #[Required]
    public string $name;

    #[Required]
    public string $value;
}
