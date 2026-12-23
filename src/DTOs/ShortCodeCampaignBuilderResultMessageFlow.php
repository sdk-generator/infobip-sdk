<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ShortCodeCampaignBuilderResultMessageFlow extends DTO
{
    public string $exampleMessage1;

    public string $exampleMessage2;

    public string $helpMessage;

    public string $optInMessage;

    public string $optOutMessage;
}
