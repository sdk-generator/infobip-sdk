<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{AppleMfbInboundMessageContentType, Choice};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundInvitationContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public Choice $choice;

    public Context2 $context;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
