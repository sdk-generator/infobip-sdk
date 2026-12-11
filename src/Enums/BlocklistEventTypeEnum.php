<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Blocklist event type.
 *
 * Used by:
 * - 2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33.BlocklistEventType
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.FormatAwareBlocklistEvents.Event
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.SimpleBlocklistEvents
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.BlockListConfigurationType
 */
enum BlocklistEventTypeEnum: string
{
    case BLOCK = 'BLOCK';
    case UNBLOCK = 'UNBLOCK';
}
