<?php

declare(strict_types=1);

namespace Innoweb\CookieConsent\Forms;

use Override;
use SilverStripe\Control\HTTPResponse;
use Innoweb\CookieConsent\CookieConsent;
use Innoweb\CookieConsent\Model\CookieGroup;
use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;

/**
 * Class CookieConsentForm
 *
 * @author Bram de Leeuw
 */
class CookieConsentForm extends Form
{
    #[Override]
    protected $extraClasses = ['cookie-consent-form'];

    public function __construct(Controller $controller, $name)
    {
        $fields = FieldList::create();
        $cookieGroups = CookieGroup::get();
        $data = CookieConsent::getConsent();

        /** @var CookieGroup $cookieGroup */
        foreach ($cookieGroups as $cookieGroup) {
            $fields->add($field = $cookieGroup->createField());
            if (in_array($cookieGroup->ConfigName, $data)) {
                $field->setValue(1);
            }
        }

        $actions = FieldList::create(
            FormAction::create(
                'submitConsent',
                _t(self::class . '.Save', 'Save selection')
            )->addExtraClass('btn-primary'),
            FormAction::create(
                'acceptAll',
                _t(self::class . '.AcceptAll', 'Accept all')
            )->addExtraClass('btn-secondary'),
            FormAction::create(
                'rejectAll',
                _t(self::class . '.RejectAll', 'Reject all')
            )->addExtraClass('btn-secondary')
        );
        parent::__construct($controller, $name, $fields, $actions);
    }

    /**
     * Submit the consent
     *
     * @param $data
     */
    public function submitConsent(array $data, Form $form): HTTPResponse
    {
        $consent = [];
        $consent = array_merge($consent, CookieConsent::config()->get('required_groups'));
        foreach (CookieConsent::config()->get('cookies') as $group => $cookies) {
            if (isset($data[$group]) && $data[$group]) {
                $consent[] = $group;
            } elseif ($group !== CookieGroup::REQUIRED_DEFAULT) {
                $consent = array_diff($consent, [$group]);
            }
        }

        CookieConsent::setConsent($consent);

        $form->sessionMessage(_t(self::class . '.FormMessage', 'Your preferences have been saved'), 'good');

        // get redirectBack URL like in RequestHandler::redirectBack()
        $controller = $this->getController();
        $url = $controller->getBackURL()
            ?: $controller->getReturnReferer()
                ?: Director::baseURL();

        // Only direct to absolute urls
        $url = Director::absoluteURL((string) $url);
        $url = Controller::join_links($url, '?acceptCookies=' . implode(',', CookieConsent::getConsent()));
        return $controller->redirect($url);
    }

    public function acceptAll(array $data, Form $form): HTTPResponse
    {
        CookieConsent::grantAll();;

        $form->sessionMessage(_t(self::class . '.FormMessage', 'Your preferences have been saved'), 'good');

        // get redirectBack URL like in RequestHandler::redirectBack()
        $controller = $this->getController();
        $url = $controller->getBackURL()
            ?: $controller->getReturnReferer()
                ?: Director::baseURL();

        // Only direct to absolute urls
        $url = Director::absoluteURL((string) $url);
        $url = Controller::join_links($url, '?acceptCookies=' . implode(',', CookieConsent::getConsent()));
        return $controller->redirect($url);
    }

    public function rejectAll(array $data, Form $form): HTTPResponse
    {
        $consent = CookieConsent::config()->get('required_groups');
        CookieConsent::setConsent($consent);

        $form->sessionMessage(_t(self::class . '.FormMessage', 'Your preferences have been saved'), 'good');

        // get redirectBack URL like in RequestHandler::redirectBack()
        $controller = $this->getController();
        $url = $controller->getBackURL()
            ?: $controller->getReturnReferer()
                ?: Director::baseURL();

        // Only direct to absolute urls
        $url = Director::absoluteURL((string) $url);
        $url = Controller::join_links($url, '?acceptCookies=' . implode(',', CookieConsent::getConsent()));
        return $controller->redirect($url);
    }
}
