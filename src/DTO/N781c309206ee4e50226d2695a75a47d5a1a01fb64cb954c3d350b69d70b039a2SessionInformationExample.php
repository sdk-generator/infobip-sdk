<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2SessionInformationExampleExternalMetadata;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2SessionInformationExample extends DTO
{
    #[Required]
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2BotInformationExample $botInformation;

    #[Required]
    public string $callbackData;

    #[Required]
    public string $componentSessionId;

    #[Required]
    public string $endUserDestination;

    #[Required]
    public string $externalId;

    #[Required]
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2SessionInformationExampleExternalMetadata $externalMetadata;

    #[Required]
    public string $sessionId;
}
