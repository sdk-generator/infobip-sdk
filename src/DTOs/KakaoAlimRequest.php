<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoAlimMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimRequest extends DTO
{
    #[Required, Length(min: 1)]
    public KakaoAlimMessageArray $messages;

    public KakaoAlimMessageRequestOptions $options;
}
