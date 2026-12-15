[{if $oViewConf->isCookieConsentMenuLinkActive()}]
    <div class="footer__cookie-settings">
        <a href="#" data-o3-cookie-settings rel="nofollow">[{oxmultilang ident="CC_MENU_LINK"}]</a>
    </div>
[{/if}]
[{$smarty.block.parent}]
