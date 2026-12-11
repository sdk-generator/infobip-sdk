<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * HMAC algorithm.
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.HmacAlgorithm
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.HmacAlgorithm
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.HmacAlgorithm
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.HmacAlgorithm
 */
enum HmacAlgorithmEnum: string
{
    case HMACMD5 = 'HMAC_MD5';
    case HMACSHA1 = 'HMAC_SHA_1';
    case HMACSHA224 = 'HMAC_SHA_224';
    case HMACSHA256 = 'HMAC_SHA_256';
    case HMACSHA384 = 'HMAC_SHA_384';
    case HMACSHA512 = 'HMAC_SHA_512';
}
