<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Channel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ScoreBase extends DTO
{
    #[Required]
    public string $audioUrl;

    #[Required]
    public string $campaignId;

    public Channel $channel;

    #[Required]
    public string $languageCode;

    public string $name;

    #[Required]
    public string $userId;
}
