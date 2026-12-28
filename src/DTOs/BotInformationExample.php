<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TestingApiChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BotInformationExample extends DTO
{
    #[Required]
    public int $botId;

    #[Required]
    public string $botName;

    #[Required]
    public string $botSender;

    #[Required]
    public TestingApiChannel $channel;

    #[Required]
    public int $testId;
}
