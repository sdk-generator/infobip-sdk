<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454MsisdnMessageFailoverOptions extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DeliveryTimeWindow $deliveryTimeWindow;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454Platform $platform;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DefaultSmsFailover $smsFailover;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ValidityPeriod $validityPeriod;
}
