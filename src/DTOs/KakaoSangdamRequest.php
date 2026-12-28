<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamRequest extends DTO
{
    #[Required, Length(min: 1)]
    public KakaoSangdamMessageArray $messages;

    public KakaoSangdamMessageRequestOptions $options;
}
