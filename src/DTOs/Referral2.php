<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ReferralSourceType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class Referral2 extends DTO
{
    public string $body;

    public string $ctwaClickId;

    public string $headline;

    #[Discriminator('type', ['IMAGE' => ReferralMediaImage2::class, 'VIDEO' => ReferralMediaVideo2::class])]
    public ReferralMediaImage2|ReferralMediaVideo2 $referralMedia;

    public string $sourceId;

    #[Required]
    public ReferralSourceType $sourceType;

    #[Required, Length(min: 1)]
    public string $sourceUrl;
}
