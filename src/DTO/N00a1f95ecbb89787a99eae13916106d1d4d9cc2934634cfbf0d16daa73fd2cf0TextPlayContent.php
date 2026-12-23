<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    Language, N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicPlayContentType
};
use \SDKRuntime\Models\DTO;

final class N00a1f95ecbb89787a99eae13916106d1d4d9cc2934634cfbf0d16daa73fd2cf0TextPlayContent extends DTO
{
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicPlayContentType $type;

    public Language $language;

    public N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779ePublicVoicePreferences $preferences;

    public float $speechRate;

    public string $text;
}
