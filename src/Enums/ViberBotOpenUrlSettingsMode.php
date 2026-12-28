<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotOpenUrlSettingsMode: string
{
    case FULLSCREEN = 'FULLSCREEN';
    case FULLSCREENLANDSCAPE = 'FULLSCREEN_LANDSCAPE';
    case FULLSCREENPORTRAIT = 'FULLSCREEN_PORTRAIT';
    case PARTIALSIZE = 'PARTIAL_SIZE';
}
