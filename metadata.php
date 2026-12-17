<?php

$sMetadataVersion = '2.1';

$aModule = [
    'id'          => 'swinde_cookie_consent',
    'title'       => [
        'de' => 'Cookie-Consent-Banner',
        'en' => 'Cookie consent banner',
    ],
    'description' => [
        'de' => 'Cookie-Abfrage mit Kategorien (Notwendig, Statistik, Marketing). Skripte lassen sich erst nach Einwilligung laden.',
        'en' => 'Cookie consent with categories (necessary, statistics, marketing). Scripts load only after consent.',
    ],
    'version'     => '1.1.1',
    'author'      => 'Steffen Winde',
    'url'         => 'https://winde-ganzig.de',
    'email'       => 'inserv@winde-ganzig.de',

    'extend'      => [
        \OxidEsales\Eshop\Core\ViewConfig::class
            => \SWinde\CookieConsent\Core\ViewConfig::class,
        \OxidEsales\Eshop\Application\Component\BasketComponent::class
            => \SWinde\CookieConsent\Component\BasketComponent::class,
        \OxidEsales\Eshop\Core\Output::class
            => \SWinde\CookieConsent\Core\Output::class,
    ],

    'blocks'      => [
        [
            'template' => 'layout/base.tpl',
            'block'    => 'base_js',
            'file'     => 'views/blocks/cookie_banner.tpl',
        ],
        // Servicemenü im Footer: Link als erster Eintrag, danach der Original-Inhalt
        [
            'template' => 'widget/footer/services.tpl',
            'block'    => 'footer_services_items',
            'file'     => 'views/blocks/footer_cookie_link.tpl',
        ],
    ],

    'settings'    => [
        ['group' => 'cc_main', 'name' => 'ccActive',          'type' => 'bool', 'value' => true],
        ['group' => 'cc_main', 'name' => 'ccLifetimeDays',    'type' => 'str',  'value' => '180'],
        ['group' => 'cc_main', 'name' => 'ccPrivacyUrl',      'type' => 'str',  'value' => '/Datenschutz/'],
        ['group' => 'cc_main', 'name' => 'ccImprintUrl',      'type' => 'str',  'value' => '/Impressum/'],
        ['group' => 'cc_menu', 'name' => 'ccMenuLink',     'type' => 'bool', 'value' => true],
        ['group' => 'cc_categories', 'name' => 'ccStatistics', 'type' => 'bool', 'value' => true],
        ['group' => 'cc_categories', 'name' => 'ccMarketing',  'type' => 'bool', 'value' => true],
        ['group' => 'cc_categories', 'name' => 'ccMedia',      'type' => 'bool', 'value' => true],
        ['group' => 'cc_tracking', 'name' => 'ccGa4Id',        'type' => 'str',  'value' => ''],
        ['group' => 'cc_tracking', 'name' => 'ccGa4Anonymize', 'type' => 'bool', 'value' => true],
        ['group' => 'cc_tracking', 'name' => 'ccMatomoUrl',    'type' => 'str',  'value' => ''],
        ['group' => 'cc_tracking', 'name' => 'ccMatomoSiteId', 'type' => 'str',  'value' => ''],
        ['group' => 'cc_tracking', 'name' => 'ccMetaPixelId',  'type' => 'str',  'value' => ''],
        ['group' => 'cc_tracking', 'name' => 'ccTestMode',      'type' => 'bool', 'value' => false],
        ['group' => 'cc_tracking', 'name' => 'ccPixelIdSource', 'type' => 'select', 'value' => 'oxid',     'constraints' => 'oxid|oxartnum'],
        ['group' => 'cc_tracking', 'name' => 'ccPixelValueMode', 'type' => 'select', 'value' => 'total',   'constraints' => 'total|products'],
    ],
];
