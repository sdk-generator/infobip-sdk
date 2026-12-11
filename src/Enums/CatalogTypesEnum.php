<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Catalog type.
 *
 * Used by:
 * - e6e93dd514df725f71bff0da51b4f6588e807f5cb84f3d1063a226fc7a7537eb.CatalogTypes
 */
enum CatalogTypesEnum: string
{
    case ARTICLES = 'ARTICLES';
    case BLANK = 'BLANK';
    case PRODUCTS = 'PRODUCTS';
    case STORES = 'STORES';
}
