<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTemplateSuggestionType;
use \SDKRuntime\Attributes\{Length, NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"endTime":{"anyOf":[{"type":"null"},{"allOf":[{"type":"object","oneOf":[{"type":"string"},{"type":"string"}]}]}]},"startTime":{"anyOf":[{"type":"null"},{"allOf":[{"type":"object","oneOf":[{"type":"string"},{"type":"string"}]}]}]}}}')]
final class RcsTemplateCreateCalendarEventSuggestion extends DTO
{
    #[Required]
    public RcsTemplateSuggestionType $type;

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
