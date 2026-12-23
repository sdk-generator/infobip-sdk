<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ThemeLayouts;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Theme extends DTO
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Colors $colors;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Images $images;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ThemeLayouts $layouts;

    #[Discriminator('type', ['BROWSER_DETECTED' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14BrowserDetectedLocalization::class, 'PRESET' => N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14PresetLocalization::class])]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14BrowserDetectedLocalization|N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14PresetLocalization $localization;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Messages $messages;
}
