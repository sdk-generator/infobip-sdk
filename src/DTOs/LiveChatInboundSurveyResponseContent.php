<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{LiveChatInboundContentType, SurveyResponseSatisfaction};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LiveChatInboundSurveyResponseContent extends DTO
{
    public LiveChatInboundContentType $type;

    public string $message;

    #[Required]
    public SurveyResponseSatisfaction $surveySatisfaction;
}
