<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\RcsTemplateSuggestionType;
use \SDKRuntime\Attributes\{Length, NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"latitude":{"anyOf":[{"type":"null"},{"allOf":[{"type":"object","oneOf":[{"type":"number","format":"double","maximum":90,"minimum":-90},{"type":"string"}]}]}]},"longitude":{"anyOf":[{"type":"null"},{"allOf":[{"type":"object","oneOf":[{"type":"number","format":"double","maximum":180,"minimum":-180},{"type":"string"}]}]}]}}}')]
final class RcsTemplateShowLocationSuggestion extends DTO
{
    #[Required]
    public RcsTemplateSuggestionType $type;

    #[Length(min: 1, max: 100)]
    public string $label;

    #[NullableField]
    public mixed $latitude;

    #[NullableField]
    public mixed $longitude;

    #[Length(min: 1, max: 2048)]
    public string $postbackData;

    #[Length(min: 1, max: 25)]
    public string $text;
}
