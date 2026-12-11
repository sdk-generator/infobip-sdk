<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Represents layout during the call.When GRID layout is selected, multiple video streams are displayed simultaneously and user can spotlight specific video stream.When SOLO layout is selected, an user can see only his video streams.If there are more than one layout in this list, the first one will be initially selected, and users can change it during the call.The default layout will be set to GRID.
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.Layout
 */
enum LayoutEnum: string
{
    case GRID = 'GRID';
    case SOLO = 'SOLO';
}
