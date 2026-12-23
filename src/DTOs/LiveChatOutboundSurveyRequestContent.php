<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundSurveyRequestContent extends DTO
{
    public LiveChatOutboundContentType $type;

    public string $followUpQuestion;

    public bool $followUpQuestionEnabled;

    public string $negativeAnswer;

    public string $positiveAnswer;

    #[Length(min: 0, max: 1000)]
    public string $question;
}
