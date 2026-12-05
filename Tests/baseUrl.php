<?php

/**
 * @file    Tests/baseUrl.php
 *
 * helper script for configTest, resolves DEPAGE_BASE in a clean process
 *
 * DEPAGE_BASE is a constant that can only be defined once per process, so the
 * protocol detection in Config::setConfigForUrl() cannot be tested from within
 * the phpunit process. This script is spawned once per case instead.
 *
 * usage: php baseUrl.php <currentUrl>
 *
 * environment:
 *      HTTPS                   server variable
 *      HTTP_X_FORWARDED_PROTO  server variable
 *      HTTP_HOST               server variable
 *      REQUEST_URI             server variable
 *
 *
 * copyright (c) 2026 Frank Hellenkamp [jonas@depage.net]
 *
 * @author    Frank Hellenkamp [jonas@depage.net]
 */

require __DIR__ . "/../Config.php";

$config = new \Depage\Config\Config();
$config->setConfigForUrl(
    [
        '*' => [],
    ],
    $argv[1] ?? ""
);

echo DEPAGE_BASE;

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
