<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType;
use \SDKRuntime\Attributes\{Length, NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"endTime":{"anyOf":[{"type":"null"},{"allOf":[{"type":"object","oneOf":[{"type":"string"},{"type":"string"}]}]}]},"startTime":{"anyOf":[{"type":"null"},{"allOf":[{"type":"object","oneOf":[{"type":"string"},{"type":"string"}]}]}]}}}')]
final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsTemplateCreateCalendarEventSuggestion extends DTO
{
    #[Required]
    public B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62SuggestionType $type;

    #[Length(min: 1, max: 500)]
    public string $description;

    #[NullableField]
    public mixed $endTime;

    #[Length(min: 1, max: 2048)]
    public string $postbackData;

    #[NullableField]
    public mixed $startTime;

    #[Length(min: 1, max: 25)]
    public string $text;

    #[Length(min: 1, max: 100)]
    public string $title;
}
