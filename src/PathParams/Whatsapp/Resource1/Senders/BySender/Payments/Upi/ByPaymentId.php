<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource1\Senders\BySender\Payments\Upi;

final class ByPaymentId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'paymentId',
        'sender',
    ];

    protected const array VALIDATION = [
        'paymentId' => [
            'minLength' => 1,
            'pattern' => '^[A-Za-z0-9\\-_.]{1,35}$',
        ],
        'sender' => [
            'minLength' => 1,
        ],
    ];

    public string $paymentId {
        set {
            $this->assigning('paymentId', $value);
            $this->paymentId = $value;
        }
    }
    public string $sender {
        set {
            $this->assigning('sender', $value);
            $this->sender = $value;
        }
    }

    public function __construct(string $paymentId, string $sender)
    {
        $this->paymentId = $paymentId;
        $this->sender = $sender;
        $this->validateLevel('request');
    }
}
