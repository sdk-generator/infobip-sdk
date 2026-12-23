<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SessionInformationExampleExternalMetadata;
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
    public SessionInformationExampleExternalMetadata $externalMetadata;

    #[Required]
    public string $sessionId;
}
