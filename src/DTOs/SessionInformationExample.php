<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SessionInformationExample\ExternalMetadata;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SessionInformationExample extends DTO
{
    #[Required]
    public BotInformationExample $botInformation;

    #[Required]
    public string $callbackData;

    #[Required]
    public string $componentSessionId;

    #[Required]
    public string $endUserDestination;

    #[Required]
    public string $externalId;

    #[Required]
    public ExternalMetadata $externalMetadata;

    #[Required]
    public string $sessionId;
}
