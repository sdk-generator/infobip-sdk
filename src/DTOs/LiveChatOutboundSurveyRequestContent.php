<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundSurveyRequestContent extends DTO
{
    public LiveChatOutboundContentType $type;

    public string $followUpQuestion;

    #[Required]
    public bool $followUpQuestionEnabled;

    public string $negativeAnswer;

    public string $positiveAnswer;

    #[Required, Length(min: 0, max: 1000)]
    public string $question;
}
