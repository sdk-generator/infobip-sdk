<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguRequest extends DTO
{
    #[Required, Items(min: 1)]
    public KakaoChinguRequestMessages $messages;

    public DefaultMessageRequestOptions $options;
}
