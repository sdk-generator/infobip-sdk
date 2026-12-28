<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Models\DTO;

final class PublicPreAnswerRequest extends DTO
{
    public StringMap $customData;

    public bool $ringing;
}
