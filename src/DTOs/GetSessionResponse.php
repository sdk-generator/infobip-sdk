<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GetSessionResponse extends DTO
{
    public GenericSession $session;
}
