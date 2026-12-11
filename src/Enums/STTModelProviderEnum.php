<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Speech-to-text model provider options.
 *
 * Used by:
 * - 08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779e.SpeechCaptureRequest.Provider
 * - 1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719.STTModelProvider
 */
enum STTModelProviderEnum: string
{
    case AZURE = 'AZURE';
    case GOOGLE = 'GOOGLE';
}
