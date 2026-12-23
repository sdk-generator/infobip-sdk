<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\AppleMfbOutboundInvitationContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundInvitationContent extends DTO
{
    public AppleMfbOutboundInvitationContentType $type;

    public string $locale;

    public StringMap $placeholders;

    #[Pattern('^[^"\']*$'), Length(min: 0, max: 1000)]
    public string $referenceId;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    public string $templateId;
}
