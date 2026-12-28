<?php
/**
 * Spinocchio for PrestaShop: shows the promotional wheel and signs the identity of the
 * logged-in customer, so that attempts are counted per account.
 *
 * @author    Atelier Demi-Lune
 * @copyright Atelier Demi-Lune
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

// Address of the service. Define it in config/defines_custom.inc.php to try the module
// with another Spinocchio instance.
defined('SPINOCCHIO_PROMO_URL') || define('SPINOCCHIO_PROMO_URL', 'https://www.spinocchio.com');

require_once __DIR__ . '/src/credentials.php';
require_once __DIR__ . '/src/display.php';
require_once __DIR__ . '/src/signature.php';

class Spinocchiopromo extends Module implements PrestaShop\PrestaShop\Core\Module\WidgetInterface
{
    const CAMPAIGN = 'SPINOCCHIOPROMO_CAMPAIGN';
    const SECRET = 'SPINOCCHIOPROMO_SECRET';
    const PLACEMENT = 'SPINOCCHIOPROMO_PLACEMENT';
    const MESSAGE = 'SPINOCCHIOPROMO_MESSAGE';
    const DISPLAY = 'SPINOCCHIOPROMO_DISPLAY';

    /** A change of format in the console is seen after this delay at most, in seconds. */
    const DISPLAY_LIFETIME = 300;

    const SHORTCODE = '[spinocchio_promo]';

    /** How the description of every cart rule created by Spinocchio starts. */
    const RULE_MARK = 'Spinocchio · ';

    /** Languages in which the wheel can be displayed. */
    const LOCALES = ['ar', 'de', 'en', 'es', 'fr', 'hi', 'it', 'ja', 'pt', 'ru', 'tr', 'zh'];

    public function __construct()
    {
        $this->name = 'spinocchiopromo';
        $this->tab = 'pricing_promotion';
        $this->version = '1.2.0';
        $this->author = 'Atelier Demi-Lune';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '1.7.8.0', 'max' => '9.99.99'];
        parent::__construct();

        $this->displayName = $this->trans('Spinocchio promotional wheel', [], 'Modules.Spinocchiopromo.Admin');
        $this->description = $this->trans('Adds your Spinocchio wheel to your store and signs each customer\'s identity, so that attempts are counted per customer.', [], 'Modules.Spinocchiopromo.Admin');
        $this->confirmUninstall = $this->trans('The settings of the wheel, including the signing secret, will be deleted.', [], 'Modules.Spinocchiopromo.Admin');
    }

    /**
     * Translations are read from the XLF files of the module.
     */
    public function isUsingNewTranslationSystem()
    {
        return true;
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('filterCmsContent')
            && $this->registerHook('actionFrontControllerInitAfter')
            && $this->registerHook('actionValidateCartRule');
    }

    public function uninstall()
    {
        foreach ([self::CAMPAIGN, self::SECRET, self::PLACEMENT, self::MESSAGE, self::DISPLAY] as $key) {
            Configuration::deleteByName($key);
        }

        return parent::uninstall();
    }

    /**
     * Settings page.
     *
     * PrestaShop has already rejected requests forged from another site, with the token in
     * the URL.
     */
    public function getContent()
    {
        $notices = Tools::isSubmit('submitSpinocchiopromo') ? $this->saveSettings() : '';
        if ('' === (string) Configuration::get(self::CAMPAIGN) || '' === (string) Configuration::get(self::SECRET)) {
            $notices .= $this->displayWarning($this->trans('The wheel is not displayed yet: enter the campaign ID and the signing secret.', [], 'Modules.Spinocchiopromo.Admin'));
        }

        return $notices . $this->renderForm();
    }

    /**
     * Saves the settings and returns the messages to display.
     *
     * The campaign and its secret change together: when an input is rejected, the pair
     * already saved is kept, if there is one, and the merchant is told which campaign it is.
     */
    private function saveSettings()
    {
        $errors = [];
        $saved = spinocchiopromo_credentials(
            (string) Configuration::get(self::CAMPAIGN),
            (string) Configuration::get(self::SECRET),
            trim((string) Tools::getValue(self::CAMPAIGN)),
            strtolower(trim((string) Tools::getValue(self::SECRET)))
        );
        Configuration::updateValue(self::CAMPAIGN, $saved['campaign']);
        Configuration::updateValue(self::SECRET, $saved['secret']);
        if ('campaign' === $saved['error']) {
            $errors[] = $this->trans('This campaign ID is not valid. Copy it from the Spinocchio console.', [], 'Modules.Spinocchiopromo.Admin');
        } elseif ('secret' === $saved['error']) {
            $errors[] = $this->trans('This signing secret is not valid: it must have 64 characters.', [], 'Modules.Spinocchiopromo.Admin');
        } elseif ('missing' === $saved['error']) {
            $errors[] = $this->trans('Each campaign has its own secret: enter the one for the new campaign.', [], 'Modules.Spinocchiopromo.Admin');
        }
        if ($errors && '' !== $saved['campaign'] && '' !== $saved['secret']) {
            $errors[] = $this->trans('The campaign already saved (%campaign%) was kept with its secret.', ['%campaign%' => $saved['campaign']], 'Modules.Spinocchiopromo.Admin');
        }

        // The merchant has just changed something: the current format must be seen.
        Configuration::deleteByName(self::DISPLAY);

        $messages = [];
        foreach (Language::getIDs(false) as $languageId) {
            $messages[$languageId] = Tools::substr(trim(strip_tags((string) Tools::getValue(self::MESSAGE . '_' . $languageId))), 0, 200);
        }
        Configuration::updateValue(self::MESSAGE, $messages);
        $this->movePlacement((string) Tools::getValue(self::PLACEMENT));

        if ($errors) {
            return $this->displayError($errors);
        }

        return $this->displayConfirmation($this->trans('Settings updated.', [], 'Modules.Spinocchiopromo.Admin'));
    }

    /**
     * Hooks the wheel to the chosen placement.
     *
     * Only the previous choice is unhooked: the merchant may have hooked the module
     * elsewhere from the Positions page.
     */
    private function movePlacement($placement)
    {
        if ('' !== $placement && !array_key_exists($placement, $this->placements())) {
            return;
        }
        $previous = (string) Configuration::get(self::PLACEMENT);
        if ($previous !== '' && $previous !== $placement) {
            $this->unregisterHook($previous);
        }
        if ($placement !== '') {
            $this->registerHook($placement);
        }
        Configuration::updateValue(self::PLACEMENT, $placement);
    }

    /**
     * Available placements: hooks displayed by the default themes of PrestaShop 1.7 to 9.
     *
     * @return array<string, string>
     */
    private function placements()
    {
        return [
            'displayHome' => $this->trans('Home page', [], 'Modules.Spinocchiopromo.Admin'),
            'displayShoppingCartFooter' => $this->trans('Below the cart', [], 'Modules.Spinocchiopromo.Admin'),
            'displayOrderConfirmation1' => $this->trans('After an order', [], 'Modules.Spinocchiopromo.Admin'),
            'displayFooterBefore' => $this->trans('Above the footer, on every page', [], 'Modules.Spinocchiopromo.Admin'),
        ];
    }

    private function renderForm()
    {
        $options = [['id' => '', 'name' => $this->trans('Only where I write the shortcode', [], 'Modules.Spinocchiopromo.Admin')]];
        foreach ($this->placements() as $hook => $label) {
            $options[] = ['id' => $hook, 'name' => $label];
        }
        $hasSecret = '' !== (string) Configuration::get(self::SECRET);
        $form = [
            'form' => [
                'legend' => ['title' => $this->trans('Settings', [], 'Modules.Spinocchiopromo.Admin'), 'icon' => 'icon-cogs'],
                'description' => $this->trans('Copy the campaign ID and the signing secret from the Spinocchio console, then add this domain to the allowed domains of the campaign: %domain%', ['%domain%' => preg_replace('/:\d+$/', '', (string) $this->context->shop->domain_ssl)], 'Modules.Spinocchiopromo.Admin'),
                'input' => [
                    [
                        'type' => 'text',
                        'name' => self::CAMPAIGN,
                        'label' => $this->trans('Campaign ID', [], 'Modules.Spinocchiopromo.Admin'),
                        'required' => true,
                    ],
                    [
                        'type' => 'password',
                        'name' => self::SECRET,
                        'label' => $this->trans('Signing secret', [], 'Modules.Spinocchiopromo.Admin'),
                        'desc' => $hasSecret
                            ? $this->trans('A secret is saved. Leave this field empty to keep it.', [], 'Modules.Spinocchiopromo.Admin')
                            : $this->trans('It stays on your server and is never sent to your customers.', [], 'Modules.Spinocchiopromo.Admin'),
                        'required' => !$hasSecret,
                    ],
                    [
                        'type' => 'select',
                        'name' => self::PLACEMENT,
                        'label' => $this->trans('Where to show the wheel', [], 'Modules.Spinocchiopromo.Admin'),
                        'desc' => $this->trans('In any case, %shortcode% shows the wheel in a page created under Design, Pages.', ['%shortcode%' => self::SHORTCODE], 'Modules.Spinocchiopromo.Admin'),
                        'class' => 'fixed-width-xxl',
                        'options' => ['query' => $options, 'id' => 'id', 'name' => 'name'],
                    ],
                    [
                        'type' => 'text',
                        'lang' => true,
                        'name' => self::MESSAGE,
                        'label' => $this->trans('Message for visitors who are not logged in', [], 'Modules.Spinocchiopromo.Admin'),
                        'desc' => $this->trans('Leave empty for the default message.', [], 'Modules.Spinocchiopromo.Admin'),
                        'maxlength' => 200,
                    ],
                ],
                'submit' => ['title' => $this->trans('Save', [], 'Modules.Spinocchiopromo.Admin')],
            ],
        ];

        $values = [
            self::CAMPAIGN => (string) Configuration::get(self::CAMPAIGN),
            // Never sent back to the page, not even to the employee who entered it.
            self::SECRET => '',
            self::PLACEMENT => (string) Configuration::get(self::PLACEMENT),
        ];
        foreach (Language::getIDs(false) as $languageId) {
            $values[self::MESSAGE][$languageId] = (string) Configuration::get(self::MESSAGE, $languageId);
        }

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->submit_action = 'submitSpinocchiopromo';
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = (int) Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG');
        $helper->tpl_vars = [
            'fields_value' => $values,
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id,
        ];

        return $helper->generateForm([$form]);
    }

    /**
     * Display at the chosen placement, or with `{widget name='spinocchiopromo'}` in a theme.
     */
    public function renderWidget($hookName, array $configuration)
    {
        $variables = $this->getWidgetVariables($hookName, $configuration);
        if (!$variables) {
            return '';
        }
        // The wheel carries the signed identity of one customer: a cached page would give it
        // to the next ones. The invitation is not cached either: it would ask customers who
        // are already logged in to log in. In a window or a drawer, it can be on every page,
        // and says nothing about anyone: taking the whole store out of the cache would cost more.
        if ('guest' !== $variables['template']) {
            $this->forbidPageCache();
        }
        $this->smarty->assign('spinocchio', $variables);

        return $this->fetch('module:' . $this->name . '/views/templates/hook/' . $variables['template'] . '.tpl');
    }

    /**
     * Values for the template, or an empty array when there is nothing to show.
     */
    public function getWidgetVariables($hookName, array $configuration)
    {
        $campaign = (string) Configuration::get(self::CAMPAIGN);
        $secret = (string) Configuration::get(self::SECRET);
        if ('' === $campaign || '' === $secret) {
            return [];
        }
        $display = $this->wheelDisplay($campaign);
        if ($display && ('NONE' === $display['mode'] || $this->context->controller instanceof OrderController)) {
            // The campaign is closed, or the customer is paying: nothing should open.
            return [];
        }
        // A guest order does not log anyone in: `isLogged` takes that into account.
        if (!$this->context->customer || !$this->context->customer->isLogged()) {
            return [
                'template' => $display ? 'guest' : 'invitation',
                'campaign_id' => $campaign,
                'display' => (string) json_encode($display),
                'scripts' => $this->_path . 'views/js/',
                'version' => $this->version,
                'login_url' => $this->loginUrl(),
                'message' => (string) Configuration::get(self::MESSAGE, $this->context->language->id),
                'container' => $this->isEdgeToEdge($hookName),
            ];
        }

        $playerId = (string) (int) $this->context->customer->id;
        // Another module can replace the identifier. The value must stay the same for a
        // given person, since attempts are counted against it.
        Hook::exec('actionSpinocchioPromoPlayerId', ['customer' => $this->context->customer, 'playerId' => &$playerId]);
        $playerId = trim((string) $playerId);
        if ('' === $playerId || strlen($playerId) > 190) {
            return [];
        }

        $issuedAt = time();

        return [
            'template' => 'wheel',
            'campaign_id' => $campaign,
            'player_id' => $playerId,
            'issued_at' => $issuedAt,
            'signature' => spinocchiopromo_sign($campaign, $playerId, $issuedAt, $secret),
            'locale' => $this->wheelLocale(),
            // An empty format spares the browser a question: the wheel goes in the page.
            'display' => (string) json_encode($display ? $display : ['mode' => 'PAGE']),
            'script_url' => rtrim(SPINOCCHIO_PROMO_URL, '/') . '/embed/promo.js',
        ];
    }

    /**
     * Language of the page, when the wheel can be displayed in it.
     */
    private function wheelLocale()
    {
        // The full code, such as pt-BR: the short one is "br" for Brazilian Portuguese.
        $locale = Tools::substr((string) $this->context->language->locale, 0, 2);

        return in_array($locale, self::LOCALES, true) ? $locale : '';
    }

    /**
     * Format chosen in the console, or null for a wheel displayed in the page.
     *
     * The server of the store asks for it, with the campaign ID and the language only. The
     * answer is kept for a few minutes, failures included: pages must not wait for it.
     *
     * @return array<string, mixed>|null
     */
    private function wheelDisplay($campaign)
    {
        $locale = $this->wheelLocale();
        $key = md5($campaign . '|' . $locale . '|' . $this->version);
        $saved = json_decode((string) Configuration::getGlobalValue(self::DISPLAY), true);
        $saved = is_array($saved) ? $saved : [];
        if (isset($saved[$key]['at']) && time() - (int) $saved[$key]['at'] < self::DISPLAY_LIFETIME) {
            return spinocchiopromo_display($saved[$key]['data']);
        }
        $url = rtrim(SPINOCCHIO_PROMO_URL, '/') . '/api/promo/v1/campaigns/' . rawurlencode($campaign) . '/display?locale=' . $locale;
        $context = stream_context_create(['http' => ['timeout' => 3, 'user_agent' => 'spinocchiopromo/' . $this->version]]);
        $answer = json_decode((string) Tools::file_get_contents($url, false, $context, 3), true);
        $display = spinocchiopromo_display(is_array($answer) && isset($answer['data']) ? $answer['data'] : null);
        // Older answers go away with the campaign or the version they came from.
        $saved = array_filter($saved, function ($entry) {
            return isset($entry['at']) && time() - (int) $entry['at'] < self::DISPLAY_LIFETIME;
        });
        $saved[$key] = ['at' => time(), 'data' => $display];
        Configuration::updateGlobalValue(self::DISPLAY, (string) json_encode($saved));

        return $display;
    }

    /**
     * Replaces the shortcode in CMS pages.
     */
    public function hookFilterCmsContent($params)
    {
        $page = $params['object'];
        $content = isset($page['content']) ? (string) $page['content'] : '';
        if (strpos($content, self::SHORTCODE) !== false) {
            // The editor wraps the shortcode in a paragraph, which cannot contain a block.
            $pattern = '~<p[^>]*>\s*' . preg_quote(self::SHORTCODE, '~') . '\s*</p>|' . preg_quote(self::SHORTCODE, '~') . '~u';
            $wheel = $this->renderWidget('filterCmsContent', []);
            $page['content'] = preg_replace_callback($pattern, function () use ($wheel) {
                return $wheel;
            }, $content);
        }

        return ['object' => $page];
    }

    /**
     * Rejects a second code when one of the two comes from the wheel.
     *
     * PrestaShop keeps two cart rules apart only if both forbid being combined: a regular
     * code of the merchant, which does not, would add up with the one from the wheel. Before
     * PrestaShop 9, the form of the cart is the only place where a module can step in.
     */
    public function hookActionFrontControllerInitAfter($params)
    {
        $controller = isset($params['controller']) ? $params['controller'] : null;
        if (!$controller instanceof CartController || !Tools::getIsset('addDiscount')) {
            return;
        }
        $id = (int) CartRule::getIdByCode(trim((string) Tools::getValue('discount_name')));
        if ($id > 0 && $this->conflictsWithCart(new CartRule($id), $this->context->cart)) {
            $controller->errors[] = $this->conflictMessage();
        }
    }

    /**
     * Same check on the cart rule itself, where PrestaShop 9 asks modules.
     */
    public function hookActionValidateCartRule($params)
    {
        // A rule already in the cart has been accepted: it is not checked again.
        if (empty($params['alreadyInCart']) && $this->conflictsWithCart($params['cart_rule'], $params['cart'])) {
            $params['isValidatedByModules'] = false;
            $params['isValidatedByModulesError'] = $this->conflictMessage();
        }
    }

    /**
     * Does the cart hold another code, with one of the two coming from the wheel?
     *
     * Automatic promotions have no code: they can still be combined.
     */
    private function conflictsWithCart($rule, $cart)
    {
        if (!Validate::isLoadedObject($cart) || !Validate::isLoadedObject($rule) || '' === (string) $rule->code) {
            return false;
        }
        foreach ($cart->getCartRules(CartRule::FILTER_ACTION_ALL, false) as $other) {
            if ((int) $other['id_cart_rule'] === (int) $rule->id || '' === (string) $other['code']) {
                continue;
            }
            // The object, not the row: PrestaShop 1.7 overwrites the description with the name.
            if ($this->isWheelRule($rule->description) || $this->isWheelRule($other['obj']->description)) {
                return true;
            }
        }

        return false;
    }

    private function isWheelRule($description)
    {
        return strpos((string) $description, self::RULE_MARK) === 0;
    }

    private function conflictMessage()
    {
        return $this->trans('This code cannot be combined with the one already in your cart.', [], 'Modules.Spinocchiopromo.Shop');
    }

    /**
     * Does the placement span the whole width of the screen?
     *
     * It does in Hummingbird, the default theme of PrestaShop 9, where each module sets its
     * own margins. Other themes already set them.
     */
    private function isEdgeToEdge($hookName)
    {
        $theme = $this->context->shop->theme;

        return in_array($hookName, ['displayHome', 'displayFooterBefore'], true)
            && in_array('hummingbird', [$theme->getName(), $theme->get('parent')], true);
    }

    /**
     * Login page, which then returns to the current page.
     */
    private function loginUrl()
    {
        $current = $this->context->shop->getBaseURL(true, false) . $_SERVER['REQUEST_URI'];

        return $this->context->link->getPageLink('authentication', true, null, ['back' => $current]);
    }

    private function forbidPageCache()
    {
        if (!headers_sent()) {
            header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0, private');
            header('X-LiteSpeed-Cache-Control: no-cache');
        }
    }
}
