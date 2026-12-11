<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f;

/**
 * MessagesApiTemplateCarouselCard
 *
 * Carousel cards.
 */
final class MessagesApiTemplateCarouselCard extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'header',
    ];

    /**
     * Body of a card.
     */
    public \InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiTemplateCarouselCard\BodyMap $body;
    /**
     * List of buttons of a card.
     */
    public \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiCarouselTemplateButtonArray $buttons;
    public \InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiTemplateCarouselCardHeader $header;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'body' => $value instanceof \stdClass ? $this->body = new \InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\MessagesApiTemplateCarouselCard\BodyMap($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
