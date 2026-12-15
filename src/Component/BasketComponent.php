<?php

declare(strict_types=1);

namespace SWinde\CookieConsent\Component;

use OxidEsales\Eshop\Core\Registry;
use SWinde\CookieConsent\Core\ContentId;

/**
 * Merkt sich "In den Warenkorb"-Aktionen in der Session. Das Meta-Pixel-Ereignis
 * AddToCart wird beim nächsten Seitenaufruf ausgegeben (und nur mit Marketing-Einwilligung).
 *
 * @mixin \OxidEsales\Eshop\Application\Component\BasketComponent
 */
class BasketComponent extends BasketComponent_parent
{
    public const SESSION_KEY = 'o3ccAddToCart';

    public function tobasket(...$args)
    {
        $result = parent::tobasket(...$args);

        try {
            $this->rememberAddToCart($args);
        } catch (\Throwable $e) {
            // Tracking darf den Warenkorb nie stören.
        }

        return $result;
    }

    private function rememberAddToCart(array $args): void
    {
        $request = Registry::getRequest();

        $productId = $args[0] ?? $request->getRequestParameter('aid');
        if (!is_string($productId) || $productId === '') {
            return;
        }

        $amountRaw = $args[1] ?? $request->getRequestParameter('am');
        $amount = is_numeric($amountRaw) && (float) $amountRaw > 0 ? (float) $amountRaw : 1.0;

        // Nur melden, wenn der Artikel wirklich im Warenkorb gelandet ist (Lagerbestand etc.)
        $session = Registry::getSession();
        $basket = $session->getBasket();
        $inBasket = false;
        foreach ($basket->getContents() as $item) {
            if ($item->getProductId() === $productId) {
                $inBasket = true;
                break;
            }
        }
        if (!$inBasket) {
            return;
        }

        $article = oxNew(\OxidEsales\Eshop\Application\Model\Article::class);
        if (!$article->load($productId)) {
            return;
        }

        $contentId = ContentId::forArticle($article);
        $price = $article->getPrice();
        $unit = $price ? round((float) $price->getBruttoPrice(), 2) : 0.0;

        $pending = $session->getVariable(self::SESSION_KEY);
        $pending = is_array($pending) ? $pending : [];
        $pending[] = [
            'content_type' => 'product',
            'content_ids'  => [$contentId],
            'content_name' => (string) $article->getFieldData('oxtitle'),
            'contents'     => [['id' => $contentId, 'quantity' => (int) ceil($amount), 'item_price' => $unit]],
            'value'        => round($unit * $amount, 2),
            'currency'     => (string) Registry::getConfig()->getActShopCurrencyObject()->name,
        ];

        $session->setVariable(self::SESSION_KEY, $pending);
    }
}
