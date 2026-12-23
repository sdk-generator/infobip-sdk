<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TikTokRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class TikTokRequest extends DTO
{
    #[Required, Items(min: 1)]
    public TikTokRequestMessages $messages;

    public TikTokMessageRequestOptions $options;
}
