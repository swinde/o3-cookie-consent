<?php

declare(strict_types=1);

namespace SWinde\CookieConsent\Core;

use OxidEsales\Eshop\Core\Registry;

/**
 * Stellt die Modul-Einstellungen in allen Templates zur Verfügung:
 * [{$oViewConf->getCookieConsentConfig()}]
 *
 * @mixin \OxidEsales\Eshop\Core\ViewConfig
 */
class ViewConfig extends ViewConfig_parent
{
    public function isCookieConsentActive(): bool
    {
        return (bool) Registry::getConfig()->getConfigParam('ccActive');
    }

    /**
     * @return array<string, mixed>
     */
    public function getCookieConsentConfig(): array
    {
        $config = Registry::getConfig();

        $lifetime = (int) $config->getConfigParam('ccLifetimeDays');
        if ($lifetime < 1 || $lifetime > 395) {
            $lifetime = 180;
        }

        return [
            'lifetimeDays' => $lifetime,
            'privacyUrl'   => (string) $config->getConfigParam('ccPrivacyUrl'),
            'imprintUrl'   => (string) $config->getConfigParam('ccImprintUrl'),
            'statistics'   => (bool) $config->getConfigParam('ccStatistics'),
            'marketing'    => (bool) $config->getConfigParam('ccMarketing'),
            'media'        => (bool) $config->getConfigParam('ccMedia'),
            'version'      => 1,
        ];
    }

    public function isCookieConsentMenuLinkActive(): bool
    {
        return $this->isCookieConsentActive()
            && (bool) Registry::getConfig()->getConfigParam('ccMenuLink');
    }

    public function getCookieConsentJson(): string
    {
        return (string) json_encode(
            $this->getCookieConsentConfig(),
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
    }

    /**
     * Liefert die GA4-Measurement-ID (G-XXXXXXXX) oder '' wenn leer/ungültig
     * bzw. die Kategorie "Statistik" deaktiviert ist.
     */
    public function getCookieConsentGa4Id(): string
    {
        $config = Registry::getConfig();
        if (!$config->getConfigParam('ccStatistics')) {
            return '';
        }

        $id = strtoupper(trim((string) $config->getConfigParam('ccGa4Id')));

        return preg_match('/^G-[A-Z0-9]{4,14}$/', $id) === 1 ? $id : '';
    }

    public function isCookieConsentGa4Anonymize(): bool
    {
        return (bool) Registry::getConfig()->getConfigParam('ccGa4Anonymize');
    }

    /**
     * Liefert die Meta-Pixel-ID (nur Ziffern) oder '' wenn leer/ungültig
     * bzw. die Kategorie "Marketing" deaktiviert ist.
     */
    public function getCookieConsentMetaPixelId(): string
    {
        $config = Registry::getConfig();
        if (!$config->getConfigParam('ccMarketing')) {
            return '';
        }

        $id = trim((string) $config->getConfigParam('ccMetaPixelId'));

        return preg_match('/^\d{5,20}$/', $id) === 1 ? $id : '';
    }

    /**
     * Primärfarbe aus dem Theme (Einstellung sPrimaryColor, Gruppe "colors").
     * Nur #RGB oder #RRGGBB wird akzeptiert, sonst die Standardfarbe.
     */
    public function getCookieConsentPrimaryColor(): string
    {
        $color = trim((string) $this->getViewThemeParam('sPrimaryColor'));

        if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color) !== 1) {
            return '#00aa55';
        }

        return strtolower($color);
    }

    /**
     * Lesbare Textfarbe (dunkel oder weiß) für Flächen in der Primärfarbe,
     * gewählt nach der relativen Luminanz (WCAG).
     */
    public function getCookieConsentPrimaryTextColor(): string
    {
        $hex = ltrim($this->getCookieConsentPrimaryColor(), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        $luminance = 0.0;
        foreach ([0.2126 => 0, 0.7152 => 2, 0.0722 => 4] as $weight => $offset) {
            $channel = hexdec(substr($hex, $offset, 2)) / 255;
            $channel = $channel <= 0.03928 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
            $luminance += $weight * $channel;
        }

        return $luminance > 0.179 ? '#111111' : '#ffffff';
    }

    /**
     * Testmodus für alle Dienste: Es wird nichts an Google, Matomo oder Meta gesendet;
     * die Aufrufe erscheinen nur in der Browser-Konsole.
     */
    public function isCookieConsentTestMode(): bool
    {
        return (bool) Registry::getConfig()->getConfigParam('ccTestMode');
    }

    /**
     * Matomo-URL (nur https), immer mit abschließendem Schrägstrich, oder '' wenn
     * leer/ungültig bzw. die Kategorie "Statistik" deaktiviert ist.
     */
    public function getCookieConsentMatomoUrl(): string
    {
        $config = Registry::getConfig();
        if (!$config->getConfigParam('ccStatistics')) {
            return '';
        }

        $url = trim((string) $config->getConfigParam('ccMatomoUrl'));
        if (preg_match('#^https://[a-z0-9.-]+(:\d{1,5})?(/[A-Za-z0-9._~/-]*)?$#i', $url) !== 1) {
            return '';
        }

        return rtrim($url, '/') . '/';
    }

    public function getCookieConsentMatomoSiteId(): string
    {
        $id = trim((string) Registry::getConfig()->getConfigParam('ccMatomoSiteId'));

        return preg_match('/^\d{1,10}$/', $id) === 1 ? $id : '';
    }

    public function isCookieConsentMatomoActive(): bool
    {
        return $this->getCookieConsentMatomoUrl() !== '' && $this->getCookieConsentMatomoSiteId() !== '';
    }

    public function getCookieConsentMatomoJson(): string
    {
        return (string) json_encode(
            ['url' => $this->getCookieConsentMatomoUrl(), 'siteId' => $this->getCookieConsentMatomoSiteId()],
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES
        );
    }

    /**
     * Prüft serverseitig, ob im Consent-Cookie die Kategorie "Marketing" erlaubt ist.
     */
    private function hasCookieConsentMarketing(): bool
    {
        $raw = $_COOKIE['o3_cookie_consent'] ?? null;
        if (!is_string($raw) || $raw === '') {
            return false;
        }

        $data = json_decode($raw, true);

        return is_array($data) && !empty($data['marketing']);
    }

    /**
     * Meta-Pixel-Ereignisse für diese Seite: AddToCart (aus der Session),
     * ViewContent (Artikeldetailseite) und Purchase (Bestellabschluss).
     * Ohne Pixel-ID oder ohne Marketing-Einwilligung kommt eine leere Liste.
     *
     * @return array<int, array{name: string, params: array<string, mixed>}>
     */
    public function getCookieConsentPixelEvents(): array
    {
        if ($this->getCookieConsentMetaPixelId() === '') {
            return [];
        }

        $session = Registry::getSession();
        $pending = $session->getVariable(\SWinde\CookieConsent\Component\BasketComponent::SESSION_KEY);
        // Immer verwerfen: ohne Einwilligung wird nichts nachträglich gemeldet.
        $session->deleteVariable(\SWinde\CookieConsent\Component\BasketComponent::SESSION_KEY);

        if (!$this->hasCookieConsentMarketing()) {
            return [];
        }

        $events = [];

        if (is_array($pending)) {
            foreach ($pending as $params) {
                $events[] = ['name' => 'AddToCart', 'params' => $params];
            }
        }

        try {
            switch (strtolower((string) $this->getActiveClassName())) {
                case 'details':
                    $event = $this->buildViewContentEvent();
                    break;
                case 'thankyou':
                    $event = $this->buildPurchaseEvent();
                    break;
                default:
                    $event = null;
            }
        } catch (\Throwable $e) {
            $event = null; // Tracking darf die Seite nie stören.
        }

        if ($event !== null) {
            $events[] = $event;
        }

        return $events;
    }

    public function getCookieConsentPixelEventsJson(): string
    {
        return (string) json_encode(
            $this->getCookieConsentPixelEvents(),
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
    }

    private function getCookieConsentCurrency(): string
    {
        return (string) Registry::getConfig()->getActShopCurrencyObject()->name;
    }

    /**
     * @return array{name: string, params: array<string, mixed>}|null
     */
    private function buildViewContentEvent(): ?array
    {
        $view = Registry::getConfig()->getActiveView();
        if (!is_object($view) || !method_exists($view, 'getProduct')) {
            return null;
        }

        $product = $view->getProduct();
        if (!$product) {
            return null;
        }

        $price = $product->getPrice();

        return [
            'name'   => 'ViewContent',
            'params' => [
                'content_type' => 'product',
                'content_ids'  => [ContentId::forArticle($product)],
                'content_name' => (string) $product->getFieldData('oxtitle'),
                'value'        => $price ? round((float) $price->getBruttoPrice(), 2) : 0.0,
                'currency'     => $this->getCookieConsentCurrency(),
            ],
        ];
    }

    /**
     * Gibt Purchase pro Bestellung nur einmal aus (Neuladen der Danke-Seite zählt nicht doppelt).
     *
     * @return array{name: string, params: array<string, mixed>}|null
     */
    private function buildPurchaseEvent(): ?array
    {
        $view = Registry::getConfig()->getActiveView();
        if (!is_object($view) || !method_exists($view, 'getOrder') || !method_exists($view, 'getBasket')) {
            return null;
        }

        $order = $view->getOrder();
        $basket = $view->getBasket();
        if (!$order || !$order->getId()) {
            return null;
        }

        $session = Registry::getSession();
        if ($session->getVariable('o3ccPurchaseSent') === $order->getId()) {
            return null;
        }

        $ids = [];
        $contents = [];
        $numItems = 0;

        if ($basket) {
            foreach ($basket->getContents() as $item) {
                $article = $item->getArticle();
                if (!$article) {
                    continue;
                }
                $id = ContentId::forArticle($article);
                $quantity = (int) $item->getAmount();
                $unitPrice = $item->getUnitPrice();

                $ids[] = $id;
                $numItems += $quantity;
                $contents[] = [
                    'id'         => $id,
                    'quantity'   => $quantity,
                    'item_price' => $unitPrice ? round((float) $unitPrice->getBruttoPrice(), 2) : 0.0,
                ];
            }
        }

        $currency = (string) $order->getFieldData('oxcurrency');
        if ($currency === '') {
            $currency = $this->getCookieConsentCurrency();
        }

        $session->setVariable('o3ccPurchaseSent', $order->getId());

        $value = (float) $order->getTotalOrderSum();
        if (Registry::getConfig()->getConfigParam('ccPixelValueMode') === 'products') {
            // Warenwert nach Rabatt: ohne Versand-, Zahlungs-, Verpackungs- und Geschenkkartenkosten
            foreach (['oxdelcost', 'oxpaycost', 'oxwrapcost', 'oxgiftcardcost'] as $field) {
                $value -= (float) $order->getFieldData($field);
            }
            $value = max(0.0, $value);
        }

        return [
            'name'   => 'Purchase',
            'params' => [
                'content_type' => 'product',
                'content_ids'  => $ids,
                'contents'     => $contents,
                'num_items'    => $numItems,
                'value'        => round($value, 2),
                'currency'     => $currency,
            ],
        ];
    }
}
