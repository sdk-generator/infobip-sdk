<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Type;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99InboundLocationMessage extends DTO
{
    public N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Context $context;

    public N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Identity $identity;

    public N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Referral $referral;

    public N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Type $type;

    #[RequestOnly]
    public string $address;

    #[RequestOnly, Required]
    public float $latitude;

    #[RequestOnly, Required]
    public float $longitude;

    #[RequestOnly]
    public string $name;

    #[RequestOnly]
    public string $url;
}
