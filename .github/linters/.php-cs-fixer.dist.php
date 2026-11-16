<?php

$projectDir = dirname(__DIR__, 2);

return (new PhpCsFixer\Config())
    // allow to run on unsupported PHP Versions
    // {@link https://github.com/PHP-CS-Fixer/PHP-CS-Fixer/blob/master/README.md#supported-php-versions}
    // available since PHP-CS-Fixer 3.76.0
    // use instead `PHP_CS_FIXER_IGNORE_ENV` env var for older versions
    ->setUnsupportedPhpVersionAllowed(true)
    // use default @link https://www.php-fig.org/per/coding-style/
    ->setRules([
        '@PER-CS' => true,
        'single_line_empty_body' => false,
        'no_extra_blank_lines' => false, // because conflict with `blank_line_between_import_groups` rule (set to true)
    ])
    // default source code to scan
    ->setFinder(
        PhpCsFixer\Finder::create()
            ->exclude('fixtures')
            ->in([$projectDir . '/src/', $projectDir . '/resources', $projectDir . '/tests/']),
    )
;
