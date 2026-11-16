<?php

declare(strict_types=1);
/**
 * This file is part of the PHP_CompatInfo package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @since Release 7.1.0
 * @author Laurent Laville
 */

use Bartlett\GraphUml\Generator\GraphVizGenerator;
use Bartlett\UmlWriter\Generator\GeneratorFactory;
use Bartlett\UmlWriter\Service\ClassDiagramRenderer;

use Clue\GraphComposer\Command\Export;

use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

require_once dirname(__DIR__) . '/autoload.php';

$umlWriter = dirname(__DIR__) . '/vendor-bin/umlwriter/vendor/autoload.php';
if (!file_exists($umlWriter) || !class_exists(GeneratorFactory::class)) {
    echo sprintf("[warning] Unable to produce UML graph: %s, package 'bartlett/umlwriter' 4.3 or greater is not installed", $_SERVER['argv'][1] ?? ''), PHP_EOL;
    exit(1);
}

$script = $_SERVER['argv'][1] ?? null;
$folder = $_SERVER['argv'][2] ?? sys_get_temp_dir();
$format = $_SERVER['argv'][3] ?? 'svg';

$graphComposer = dirname(__DIR__) . '/vendor-bin/graph-composer/vendor/autoload.php';
if ('graph-composer' == $script) {
    if (!file_exists($graphComposer)) {
        exit(1);
    }

    /**
     * Because my fork of `clue/graph-composer`
     * still used `jms/composer-deps-analyzer` that don't have any version PHP 8.4+ compatible
     */
    error_reporting(E_ALL & ~E_DEPRECATED);

    $export = new Export('export');
    $target = $folder . '/graph-composer.svg';
    $input = new ArrayInput([
        'dir' => dirname(__DIR__),
        'output' => $target,
        '--depth' => 2,
        '--orientation' => 'LR',
    ]);
    $status = $export->run($input, new NullOutput());
    echo "[info] " . ($status != 0 ? 'no' : $target) . ' file generated' . PHP_EOL;
    exit($status);
}

$baseDir = __DIR__ . DIRECTORY_SEPARATOR . $script . DIRECTORY_SEPARATOR;
$available = is_dir($baseDir) && file_exists($baseDir);

if (empty($script) || !$available) {
    throw new LogicException(sprintf('Unable to build a graph for unknown script "%s"', $script));
}

$resources = [
    $baseDir . '/datasource.php',
    $baseDir . '/options.php',
];

foreach ($resources as $resource) {
    if (file_exists($resource)) {
        $variable = basename($resource, '.php');
        $$variable = require $resource;
    }
}

$generatorFactory = new GeneratorFactory();
/** @var GraphVizGenerator $generator */
$generator = $generatorFactory->createInstance('graphviz', $format);

$renderer = new ClassDiagramRenderer();
// generates UML class diagram of all objects found in dataSource (in graphviz format)
$graph = $renderer($datasource(), $generator, $options ?? []);

// writes graph statements to file
$output = rtrim($folder, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $script . '.html.gv';
file_put_contents($output, $generator->createScript($graph));

$output = rtrim($folder, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $script . '.graphviz.' . $format;
$cmdFormat = '%E -T%F %t -o ' . $output;
$target = $generator->createImageFile($graph, $cmdFormat);
echo "[info] " . (empty($target) ? 'no' : $target) . ' file generated' . PHP_EOL;
