<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Ivr\Resource1\Messages\Post;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class DeliveryTime extends DTO
{
    #[Format('int32')]
    public int $hour;

    #[Format('int32')]
    public int $minute;
}
