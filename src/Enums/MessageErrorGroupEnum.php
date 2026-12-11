<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Error group name that describes which category the error code belongs to.
 *
 * Used by:
 * - 14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cb.MessageErrorGroup
 * - 1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215.MessageErrorGroup
 * - 20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630.MessageErrorGroup
 * - 267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5.MessageErrorGroup
 * - 34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1.MessageErrorGroup
 * - 382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454.MessageErrorGroup
 * - 3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2c.MessageErrorGroup
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.MessageErrorGroup
 * - 747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0.MessageErrorGroup
 * - 8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181.MessageErrorGroup
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.MessageErrorGroup
 * - 9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488.MessageErrorGroup
 * - and 6 more
 */
enum MessageErrorGroupEnum: string
{
    case HANDSETERRORS = 'HANDSET_ERRORS';
    case OK = 'OK';
    case OPERATORERRORS = 'OPERATOR_ERRORS';
    case USERERRORS = 'USER_ERRORS';
}
