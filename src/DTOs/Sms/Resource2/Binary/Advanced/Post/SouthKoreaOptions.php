<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post;

use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class SouthKoreaOptions extends DTO
{
    #[Format('int32')]
    public int $resellerCode;

    #[Length(min: 0, max: 66)]
    public string $title;
}
