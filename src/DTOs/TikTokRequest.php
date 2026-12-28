<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TikTokMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TikTokRequest extends DTO
{
    #[Required, Length(min: 1)]
    public TikTokMessageArray $messages;

    public TikTokMessageRequestOptions $options;
}
