<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Channel the voice action is configured on.
 *
 * Used by:
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.ChannelVoiceSetup.Channel
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.VoiceChannel
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.VoiceChannelSetup.Channel
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.WhatsappChannelSetup.Channel
 * - Numbers.Resource2.Numbers.ByNumberKey.Voice.Delete.Query.Channel
 */
enum VoiceChannelEnum: string
{
    case VOICE = 'VOICE';
    case WHATSAPP = 'WHATSAPP';
}
