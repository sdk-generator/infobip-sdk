<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsApiResponseMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class RcsApiResponse extends DTO
{
    #[Required, Items(min: 1)]
    public RcsApiResponseMessages $messages;
}
