<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    ViberBotOpenUrlMediaType, ViberBotOpenUrlSettingsActionButton, ViberBotOpenUrlSettingsFooterType,
    ViberBotOpenUrlSettingsMode, ViberBotOpenUrlSettingsTitleType, ViberBotOpenUrlType
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ViberBotOpenUrlSettings extends DTO
{
    public ViberBotOpenUrlSettingsActionButton $actionButton;

    #[Length(min: 1, max: 2147483647)]
    public string $actionPredefinedUrl;

    public string $actionReplyData;

    public ViberBotOpenUrlSettingsMode $browserDisplayMode;

    #[Length(min: 0, max: 15)]
    public string $customTitle;

    public ViberBotOpenUrlSettingsFooterType $footerType;

    public ViberBotOpenUrlSettingsMediaPlayer $mediaPlayer;

    public ViberBotOpenUrlMediaType $openUrlMediaType;

    public ViberBotOpenUrlType $openUrlType;

    public ViberBotOpenUrlSettingsTitleType $titleType;
}
