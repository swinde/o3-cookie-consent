<?php

declare(strict_types=1);

namespace SWinde\CookieConsent\Core;

/**
 * Filtert die fertige Seite: iframes von YouTube und Google Maps werden bis zur
 * Einwilligung "Externe Medien" durch einen Platzhalter ersetzt.
 *
 * @mixin \OxidEsales\Eshop\Core\Output
 */
class Output extends Output_parent
{
    public function process($sValue, $sClassName)
    {
        $value = parent::process($sValue, $sClassName);

        if (!is_string($value) || stripos($value, '<iframe') === false) {
            return $value;
        }

        try {
            return EmbedFilter::filter($value);
        } catch (\Throwable $e) {
            return $value; // Im Zweifel die Seite unverändert ausgeben.
        }
    }
}
