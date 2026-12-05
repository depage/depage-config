<?php

/**
 * @file    Tests/readConfig.php
 *
 * helper script for configTest, reads a configuration file in a clean process
 *
 * readConfig() takes the url of the request from the DEPAGE_CLI_URL constant
 * in the cli. A constant can only be defined once per process and the
 * phpunit process runs every test in the same process, so the cases that need
 * a cli url are run here instead.
 *
 * usage: php readConfig.php <cli url>
 *
 * The script also documents that reading a configuration file must not
 * require the constant: without an argument the empty url is used.
 *
 *
 * copyright (c) 2026 Frank Hellenkamp [jonas@depage.net]
 *
 * @author    Frank Hellenkamp [jonas@depage.net]
 */

require __DIR__ . '/../Config.php';

// the constant is optional: readConfig() has to work without it
if (($argv[1] ?? '') !== '-') {
    define('DEPAGE_CLI_URL', $argv[1] ?? '');
}

$config = new \Depage\Config\Config();
$config->readConfig(__DIR__ . '/configFixture.php');

echo $config->globalKeyString ?? '';

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */