<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c;

/**
 * KakaoChinguOutboundImageWideVariableContent
 */
final class KakaoChinguOutboundImageWideVariableContent extends \InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundContent
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const array VALIDATION = [
        'templateCode' => [
            'minLength' => 0,
            'maxLength' => 50,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Buttons placeholder values. Required only if the template contains button placeholders.
     */
    public \InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundImageWideVariableContent\ButtonDataMap $buttonData;
    /**
     * Coupon placeholder values. Required only if the template contains coupon placeholders.
     */
    public \InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundImageWideVariableContent\CouponDataMap $couponData;
    /**
     * Image values to override images from the template. Each entry must contain 'img_url' key with the image URL value.
     */
    public \InfobipSDK\Collections\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundImageWideVariableContent\ImageDataMapArray $imageData;
    /**
     * Message placeholder values. Required only if the template contains message placeholders.
     */
    public \InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundImageWideVariableContent\MessageDataMap $messageData;
    /**
     * Brand message template code.
     */
    public string $templateCode {
        set {
            $this->assigning('templateCode', $value);
            $this->templateCode = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'buttonData' => $value instanceof \stdClass ? $this->buttonData = new \InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundImageWideVariableContent\ButtonDataMap($value) : parent::assignMember($name, $value),
            'couponData' => $value instanceof \stdClass ? $this->couponData = new \InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundImageWideVariableContent\CouponDataMap($value) : parent::assignMember($name, $value),
            'messageData' => $value instanceof \stdClass ? $this->messageData = new \InfobipSDK\DTOs\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c\KakaoChinguOutboundImageWideVariableContent\MessageDataMap($value) : parent::assignMember($name, $value),
            'templateCode' => is_string($value) ? $this->templateCode = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
