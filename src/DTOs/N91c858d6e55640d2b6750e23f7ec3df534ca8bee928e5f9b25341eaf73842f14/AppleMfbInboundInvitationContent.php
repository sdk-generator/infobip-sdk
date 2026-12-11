<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14;

/**
 * AppleMfbInboundInvitationContent
 */
final class AppleMfbInboundInvitationContent extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'requestIdentifier' => [
            'minLength' => 1,
        ],
    ];

    public \InfobipSDK\Enums\ChoiceEnum $choice;
    public \InfobipSDK\DTOs\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14\Context $context;
    /**
     * Request identifier.
     */
    public string $requestIdentifier {
        set {
            $this->assigning('requestIdentifier', $value);
            $this->requestIdentifier = $value;
        }
    }
    public \InfobipSDK\Enums\AppleMfbInboundMessageContentTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'choice' => is_string($value) ? $this->choice = \InfobipSDK\Enums\ChoiceEnum::from($value) : parent::assignMember($name, $value),
            'context' => $value instanceof \stdClass ? $this->context = new \InfobipSDK\DTOs\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14\Context($value) : parent::assignMember($name, $value),
            'requestIdentifier' => is_string($value) ? $this->requestIdentifier = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \InfobipSDK\Enums\AppleMfbInboundMessageContentTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
