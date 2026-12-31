<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'ns_feedback-plugin-feedback' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:ns_feedback/Resources/Public/Icons/plugin-feedback.svg',
    ],
    'tx_nsfeedback_domain_model_feedbacks' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:ns_feedback/Resources/Public/Icons/plugin-feedback.svg',
    ],
    'tx_nsfeedback_domain_model_report' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:ns_feedback/Resources/Public/Icons/plugin-feedback.svg',
    ],
];
