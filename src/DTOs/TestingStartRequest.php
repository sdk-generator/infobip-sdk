<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TestingStartRequest extends DTO
{
    #[Required]
    public int $botId;

    public string $sender;

    #[Required, Length(min: 1)]
    public string $webhookUrl;
}
