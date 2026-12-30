<?php

$finder = (new PhpCsFixer\Finder())
    ->in(__DIR__)
    ->exclude('var')
    ->notPath([
        '#^packs/Status/#', // shared pack, identical in every project: formatted with the reference copy's style
        '#^tools/composer-audit/#', // shared script, identical in every project (recipe claude-composer-audit.md)
        'config/bundles.php',
        'config/reference.php',
    ])
;

return (new PhpCsFixer\Config())
    ->setRules([
        '@Symfony' => true,
        // House style: `$dir . '/' . $name` and `$x === null`, as the code was already written.
        'concat_space' => ['spacing' => 'one'],
        'yoda_style' => false,
        // No trailing dot forced at the end of docblock summaries.
        'phpdoc_summary' => false,
        // Promoted constructors keep their `) {}`.
        'single_line_empty_body' => true,
        // Root classes are imported (`use Exception;` … `new Exception()`), not written `\Exception`.
        'global_namespace_import' => ['import_classes' => true, 'import_constants' => false, 'import_functions' => false],
    ])
    ->setFinder($finder)
;
