<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Choice, Type16};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundInvitationContent extends DTO
{
    public Type16 $type;

    public Choice $choice;

    public Context2 $context;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
