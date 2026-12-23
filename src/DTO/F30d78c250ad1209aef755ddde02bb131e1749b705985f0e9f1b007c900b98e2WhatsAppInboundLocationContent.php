<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundContentType;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundLocationContent extends DTO
{
    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundContentType $type;

    public string $address;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Context $context;

    #[Range(min: -90, max: 90)]
    public float $latitude;

    #[Range(min: -180, max: 180)]
    public float $longitude;

    public string $name;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Referral $referral;

    public string $url;
}
