<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14;

/**
 * AppleMfbOutboundMediaContent
 */
final class AppleMfbOutboundMediaContent extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'urls' => [
            'minItems' => 1,
        ],
    ];

    public \InfobipSDK\Enums\AppleMfbOutboundMessageContentTypeEnum $type;
    /**
     * URLs of the media being sent. Only images and videos can be presented as a gallery (stacked on top of each other).
     */
    public \InfobipSDK\Collections\UrlsArray $urls {
        set {
            $this->assigning('urls', $value);
            $this->urls = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\AppleMfbOutboundMessageContentTypeEnum::from($value) : parent::assignMember($name, $value),
            'urls' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \InfobipSDK\Collections\UrlsArray::class, 'string')) !== null ? $this->urls = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
