<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Theme\Layouts;
use \InfobipSDK\DTOs\CallLink\Resource1\Configs\Get\Images;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class Theme extends DTO
{
    public Colors $colors;

    public Images $images;

    public Layouts $layouts;

    #[Discriminator('type', ['BROWSER_DETECTED' => BrowserDetectedLocalization::class, 'PRESET' => PresetLocalization::class])]
    public BrowserDetectedLocalization|PresetLocalization $localization;

    public Messages $messages;
}
