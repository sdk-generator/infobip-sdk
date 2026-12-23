<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\PublicSayRequestLanguage;
use \SDKRuntime\Attributes\{Discriminator, Format, Required};
use \SDKRuntime\Models\DTO;

final class PublicSayRequest extends DTO
{
    public StringMap $customData;

    #[Required]
    public PublicSayRequestLanguage $language;

    #[Format('int32')]
    public int $loopCount;

    public PublicVoicePreferences $preferences;

    public float $speechRate;

    #[Discriminator('type', ['DTMF' => DtmfTermination::class])]
    public DtmfTermination $stopOn;

    #[Required]
    public string $text;
}
