<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Advanced\Post;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class DeliveryTime extends DTO
{
    #[Required, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[Required, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}
