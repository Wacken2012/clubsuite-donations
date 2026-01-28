<?php
declare(strict_types=1);

namespace OCA\ClubSuiteDonations\AppInfo;

use OCA\ClubSuiteDonations\Privacy\Register;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\IContainer;
use OCA\ClubSuiteDonations\Service\CacheService;
use OCA\ClubSuiteDonations\Service\EventService;
use OCA\ClubSuiteDonations\Listener\SpendenBasicEventListener;
use OCA\ClubSuiteDonations\Listener\SpendenCallbackEventListener;
use OCA\ClubSuiteDonations\Listener\SpendenRequestDataEventListener;
use OCA\ClubSuiteDonations\Events\SpendenBasicEvent;
use OCA\ClubSuiteDonations\Events\SpendenCallbackEvent;
use OCA\ClubSuiteDonations\Events\SpendenRequestDataEvent;

if (!\class_exists('OCA\ClubSuiteDonations\AppInfo\Application', false)) {
class Application extends App implements IBootstrap {
    public const APP_ID = 'clubsuite-donations';

    public function __construct(array $urlParams = []) {
        parent::__construct(self::APP_ID, $urlParams);
        $container = $this->getContainer();
        $container->registerService('CacheService', function(IContainer $c){ return new CacheService($c->query('ICache')); });
        $container->registerService('EventService', function(IContainer $c){ return new EventService(\OC::$server->getEventDispatcher()); });
    }

    public function register(IRegistrationContext $context): void {
        $context->registerEventListener(SpendenBasicEvent::class, SpendenBasicEventListener::class);
        $context->registerEventListener(SpendenCallbackEvent::class, SpendenCallbackEventListener::class);
        $context->registerEventListener(SpendenRequestDataEvent::class, SpendenRequestDataEventListener::class);
    }

    public function boot(IBootContext $context): void {
        $context->injectFn(function(\OCP\IContainer $c) {
            if (\interface_exists('\OCP\Privacy\IManager')) {
                $c->get(\OCP\Privacy\IManager::class)->registerProvider(Register::class);
            }
        });
    }
}

}
