<?php

declare(strict_types=1);

namespace EnderecoPlentyOneClient\Migrations;

use EnderecoPlentyOneClient\Enums\Language;
use EnderecoPlentyOneClient\Enums\LogCode;
use EnderecoPlentyOneClient\Enums\OrderTag;
use EnderecoPlentyOneClient\Services\PluginLogger;
use EnderecoPlentyOneClient\Services\PluginTranslator;

/**
 * PROBE, not for release: logs what the translator returns inside runOnBuild.
 * A missing translation comes back as the full key ("EnderecoPlentyOneClient::tag....").
 */
final class ProbeTranslationsInMigration20261208c
{
    public function run(): void
    {
        $translator = pluginApp(PluginTranslator::class);
        $logger = pluginApp(PluginLogger::class);

        $logger->report(LogCode::MASTER_DATA_CREATED, [
            'probe' => 'translations in runOnBuild',
            'existing de' => $translator->trans(OrderTag::ADDRESS_VALID, [], Language::GERMAN),
            'existing en' => $translator->trans(OrderTag::ADDRESS_VALID, [], Language::ENGLISH),
            'existing default' => $translator->trans(OrderTag::ADDRESS_VALID),
            'new de' => $translator->trans('tag.probeNewKey', [], Language::GERMAN),
            'new en' => $translator->trans('tag.probeNewKey', [], Language::ENGLISH),
            'missing' => $translator->trans('tag.probeMissingKey', [], Language::ENGLISH),
            'all languages' => implode(' | ', $translator->transAllLanguages(OrderTag::ADDRESS_VALID)),
        ]);
    }
}
