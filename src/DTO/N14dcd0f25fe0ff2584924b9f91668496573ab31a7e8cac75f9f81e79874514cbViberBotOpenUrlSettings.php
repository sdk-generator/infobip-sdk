<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentScope,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlMediaType,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsActionButton,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsFooterType,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsMode,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsTitleType
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettings extends DTO
{
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsActionButton $actionButton;

    #[Length(min: 1, max: 2147483647)]
    public string $actionPredefinedUrl;

    public string $actionReplyData;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsMode $browserDisplayMode;

    #[Length(min: 0, max: 15)]
    public string $customTitle;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsFooterType $footerType;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsMediaPlayer $mediaPlayer;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlMediaType $openUrlMediaType;

    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edContentScope $openUrlType;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotOpenUrlSettingsTitleType $titleType;
}
