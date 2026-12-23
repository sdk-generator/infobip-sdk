<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralSourceType;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Referral extends DTO
{
    public string $body;

    public string $ctwaClickId;

    public string $headline;

    #[Discriminator('type', ['IMAGE' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralMediaImage::class, 'VIDEO' => F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralMediaVideo::class])]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralMediaImage|F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralMediaVideo $referralMedia;

    public string $sourceId;

    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralSourceType $sourceType;

    #[Required, Length(min: 1)]
    public string $sourceUrl;
}
