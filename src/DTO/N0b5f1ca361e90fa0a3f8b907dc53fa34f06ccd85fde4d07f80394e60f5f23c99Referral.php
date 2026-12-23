<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralSourceType;
use \SDKRuntime\Attributes\{Discriminator, RequestOnly};
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99Referral extends DTO
{
    #[RequestOnly]
    public string $body;

    #[RequestOnly]
    public string $ctwaClickId;

    #[RequestOnly]
    public string $headline;

    #[Discriminator('type', ['IMAGE' => A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512ReferralMediaImage::class, 'VIDEO' => A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512ReferralMediaVideo::class]), RequestOnly]
    public A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512ReferralMediaImage|A4e0c51a24a360282e1a40c61554d239555404b786d84603912030fc4cdbb512ReferralMediaVideo $referralMedia;

    #[RequestOnly]
    public string $sourceId;

    #[RequestOnly]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2ReferralSourceType $sourceType;

    #[RequestOnly]
    public string $sourceUrl;
}
