<?php

namespace FelixNagel\T3extblogCaptcha\ViewHelpers;

/**
 * This file is part of the "t3extblog_captcha" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

use TYPO3\CMS\Core\Crypto\HashService;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class CaptchaViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function __construct(protected HashService $hashService)
    {
    }

    public function initializeArguments(): void
    {
        $this->registerArgument('settings', 'array', 'T3extblog spamSettings TypoScript object', true);
    }

    public function render()
    {
        $settings = (array)$this->arguments['settings'];
        $secret = $settings['secret'] ?? $settings['captcha'];

        $first = rand(1, 10);
        $last = rand(1, 10);
        $sum = $first + $last;

        return [
            'settings' => $settings,
            'calc' => $first.' + '.$last,
            'sum' => $sum,
            'hash' => $this->hashService->hmac($sum, $secret),
        ];
    }
}
