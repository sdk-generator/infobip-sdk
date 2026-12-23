<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamRequest extends DTO
{
    #[Required, Items(min: 1)]
    public KakaoSangdamRequestMessages $messages;

    public KakaoSangdamMessageRequestOptions $options;
}
