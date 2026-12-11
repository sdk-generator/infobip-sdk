<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * RBM agents can be hosted in one of three regions: North America, Europe, or Asia Pacific, to help businesses comply with regional and regulatory requirements. Select the region based on the country where you plan to launch the sender. Please note that the hosting region cannot be changed once the sender is created.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.HostingRegion
 */
enum HostingRegionEnum: string
{
    case ASIAPACIFIC = 'ASIA_PACIFIC';
    case EUROPE = 'EUROPE';
    case NORTHAMERICA = 'NORTH_AMERICA';
}
