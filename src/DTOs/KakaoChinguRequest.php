<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguMessageArray;
use \InfobipSDK\DTOs\KakaoChinguRequest\DefaultMessageRequestOptions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoChinguRequest extends DTO
{
    #[Required, Length(min: 1)]
    public KakaoChinguMessageArray $messages;

    public DefaultMessageRequestOptions $options;
}
