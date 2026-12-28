<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MailForwardActionDocs extends DTO
{
    #[Required]
    public MoActionType $type;

    public string $description;

    #[Required, Length(min: 1)]
    public string $mail;
}
