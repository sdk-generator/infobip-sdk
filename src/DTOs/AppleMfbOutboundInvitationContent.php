<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundInvitationContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    public string $locale;

    #[Required]
    public StringMap $placeholders;

    #[Required, Pattern('^[^"\']*$'), Length(min: 0, max: 1000)]
    public string $referenceId;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    #[Required]
    public string $templateId;
}
