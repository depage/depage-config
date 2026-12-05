<?php

/**
 * A configuration file for the tests, in the format readConfig() expects: an
 * array of sections keyed by url pattern.
 *
 * The patterns follow the ones in configTest, so that the section which is
 * matched depends on the url the test runs with.
 */

return [
    '*' => [
        'globalKeyString' => 'global value',
    ],
    '*/path/' => [
        'globalKeyString' => 'overridden wildcard path',
    ],
    'domain.com/path/' => [
        'globalKeyString' => 'overridden domain path',
    ],
];