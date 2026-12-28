<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Ott\Rcs\Resource1\Message\Post\SingleMessageInfoArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsApiResponse extends DTO
{
    #[Required, Length(min: 1)]
    public SingleMessageInfoArray $messages;
}
