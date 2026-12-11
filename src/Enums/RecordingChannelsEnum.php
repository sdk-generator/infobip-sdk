<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Audio channel mode. If set to `STEREO`, incoming audio from the endpoint is recorded on the left channel and outgoing audio on the right channel.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.RecordingChannels
 */
enum RecordingChannelsEnum: string
{
    case MONO = 'MONO';
    case STEREO = 'STEREO';
}
