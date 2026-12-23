<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingApiChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2BotInformationExample extends DTO
{
    #[Required]
    public int $botId;

    #[Required]
    public string $botName;

    #[Required]
    public string $botSender;

    #[Required]
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2TestingApiChannel $channel;

    #[Required]
    public int $testId;
}
