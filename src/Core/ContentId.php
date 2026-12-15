<?php

declare(strict_types=1);

namespace SWinde\CookieConsent\Core;

use OxidEsales\Eshop\Core\Registry;

/**
 * Liefert die Artikel-ID, die an das Meta Pixel gemeldet wird.
 * Sie muss zur ID im Produktkatalog (Feed) bei Meta passen.
 */
class ContentId
{
    /**
     * @param \OxidEsales\Eshop\Application\Model\Article $article
     */
    public static function forArticle($article): string
    {
        $shopId = (string) $article->getId();

        if (Registry::getConfig()->getConfigParam('ccPixelIdSource') !== 'oxartnum') {
            return $shopId;
        }

        $artNum = trim((string) $article->getFieldData('oxartnum'));

        return $artNum !== '' ? $artNum : $shopId;
    }
}
