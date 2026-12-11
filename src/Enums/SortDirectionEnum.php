<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.SortDirection
 * - 284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972c.Direction
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.SortDirection
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.SortDirection
 * - 7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352e.SortDirection
 * - b979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866.Direction
 */
enum SortDirectionEnum: string
{
    case ASC = 'ASC';
    case DESC = 'DESC';
}
