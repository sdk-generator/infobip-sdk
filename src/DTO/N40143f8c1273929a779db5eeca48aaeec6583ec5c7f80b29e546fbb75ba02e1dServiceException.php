<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1dServiceExceptionValidationErrors;
use \SDKRuntime\Models\DTO;

final class N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1dServiceException extends DTO
{
    public ?string $messageId;

    public ?string $text;

    public ?N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1dServiceExceptionValidationErrors $validationErrors;
}
