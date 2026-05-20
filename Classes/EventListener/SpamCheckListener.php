<?php

namespace FelixNagel\T3extblogCaptcha\EventListener;

/**
 * This file is part of the "t3extblog_captcha" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use FelixNagel\T3extblog\Event\SpamCheckEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Crypto\HashService;

#[AsEventListener]
class SpamCheckListener
{
    public function __construct(protected HashService $hashService)
    {
    }

    public function __invoke(SpamCheckEvent $event): void
    {
        $sum = $event->getArguments()['captcha'];
        $secret = $settings['secret'] ?? $event->getSettings()['captcha'];

        if ($this->hashService->hmac($sum, $secret) !== $event->getArguments()['captcha_hash']) {
            $event->setSpamPoints($event->getSpamPoints() + (int)$event->getSettings()['captcha']);
        }
    }
}
