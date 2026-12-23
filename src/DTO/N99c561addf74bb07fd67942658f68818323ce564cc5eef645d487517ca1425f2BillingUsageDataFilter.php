<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Integers, N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterCategories,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterDirections,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterPlatforms,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterSubCategories, Strings
};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"accountKeys":{"uniqueItems":true},"campaignIds":{"uniqueItems":true},"campaignReferenceIds":{"uniqueItems":true},"categories":{"uniqueItems":true,"allOf":[{"enum":["AGENTOS","AI","APPLE_MB","CARRIER_LOOKUP","EMAIL","EMAIL_VALIDATION","KAKAO","LIVE_CHAT","MMS","MMS_OPERATOR_FEE","MOBILE_PUSH","NUMBER_LOOKUP","OPEN_CHANNEL","RCS","RCS_OPERATOR_FEE","SMS","SMS_OPERATOR_FEE","VIBER","VOICE_VIDEO","WHATSAPP"]}]},"countryCodes":{"uniqueItems":true},"directions":{"uniqueItems":true},"platforms":{"uniqueItems":true},"senderTypes":{"uniqueItems":true},"senders":{"uniqueItems":true},"subCategories":{"uniqueItems":true,"allOf":[{"enum":["AUDIO_STREAMING","CONFERENCING","FLASH","KAKAO_A","KAKAO_B","KAKAO_S","MISSED_CALL","NEURAL_TEXT_TO_SPEECH","PHONE","RECORDING_STORAGE","SPEECH_CAPTURE","SPEECH_TRANSCRIPTION","VIBER_BC","VIBER_BM","VIBER_BOTS","VIDEO_COMPOSITION","VOICE_AMD","VOICE_RECORDING","WEBRTC","WHATSAPP_BC"]}]},"templateIds":{"uniqueItems":true},"trafficTypes":{"uniqueItems":true}}}')]
final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilter extends DTO
{
    public Strings $accountKeys;

    public Integers $campaignIds;

    public Strings $campaignReferenceIds;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterCategories $categories;

    public Strings $countryCodes;

    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2DateInterval $dateInterval;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterDirections $directions;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterPlatforms $platforms;

    public Strings $senderTypes;

    public Strings $senders;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2BillingUsageDataFilterSubCategories $subCategories;

    public Strings $templateIds;

    public Strings $trafficTypes;
}
