<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoAlimRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimRequest extends DTO
{
    #[Required, Items(min: 1)]
    public KakaoAlimRequestMessages $messages;

    public KakaoAlimMessageRequestOptions $options;
}
