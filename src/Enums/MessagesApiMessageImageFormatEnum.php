<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Image format. Use `GIF` to enable animated GIF rendering. Supported only by `VIBER_BM`.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMessageImageFormat
 * - 9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488.ViberImageFormat
 */
enum MessagesApiMessageImageFormatEnum: string
{
    case GIF = 'GIF';
    case IMG = 'IMG';
}
