<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CatalogTypes: string
{
    case ARTICLES = 'ARTICLES';
    case BLANK = 'BLANK';
    case PRODUCTS = 'PRODUCTS';
    case STORES = 'STORES';
}
