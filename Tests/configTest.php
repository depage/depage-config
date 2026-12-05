<?php

use PHPUnit\Framework\TestCase;

require __DIR__ . "/../Config.php";

class BaseClassWithDefaults
{
    public $defaults = [
        'globalKeyString' => "base class value",
        'globalKeyArray' => [
            'key1' => "bla",
        ],
    ];
}

class ChildClassWithDefaults extends BaseClassWithDefaults
{
    public $defaults = [
        'globalKeyString' => "child class value",
        'globalKeyNumber' => 1,
    ];
}

class configTest extends TestCase
{
    protected $config;
    protected $testConfig;

    // {{{ setUp()
    /**
     * @brief setUp
     *
     * @param mixed
     * @return void
     **/
    public function setUp(): void
    {
        $this->config = new \Depage\Config\Config();
        $this->testConfig = [
            '*' => [
                'globalKeyNumber' => 1,
                'globalKeyString' => "global value",
                'globalKeyArray1' => [
                    'key1' => "bla",
                    'key2' => "blub",
                ],
                'globalKeyArray2' => [
                    'key1' => "bla",
                    'key2' => "blub",
                ],
            ],
            '*/path/' => [
                'globalKeyString' => "overridden wildcard path",
                'globalKeyArray2' => [
                    'key1' => "bla2",
                    'key2' => "blub2",
                ],
            ],
            '*/path?/' => [
                'globalKeyString' => "overridden character wildcard",
            ],
            '*/**/path/' => [
                'globalKeyString' => "overridden deep wildcard",
            ],
            'domain.com/path/' => [
                'globalKeyString' => "overridden domain path",
                'globalKeyArray2' => [
                    'key1' => "bla3",
                    'key2' => "blub3",
                ],
            ],
        ];
    }
    // }}}

    // {{{ testSetConfigWithArray()
    public function testSetConfigWithArray()
    {
        $this->config->setConfig([
            "key1" => "bla",
            "key2" => [
                "sub" => [
                    "subsub" => "blum",
                ],
            ],
        ]);

        $this->assertEquals("bla", $this->config->key1);
        $this->assertEquals("bla", $this->config["key1"]);

        $this->assertEquals("blum", $this->config->key2->sub->subsub);
        $this->assertEquals("blum", $this->config["key2"]["sub"]["subsub"]);
    }
    // }}}
    // {{{ testSetConfigWithConfig()
    public function testSetConfigWithConfig()
    {
        $conf = new \Depage\Config\Config();
        $conf->setConfig([
            "key1" => "bla",
            "key2" => [
                "sub" => [
                    "subsub" => "blum",
                ],
            ],
        ]);
        $this->config->setConfig($conf);

        $this->assertEquals("bla", $this->config->key1);
        $this->assertEquals("bla", $this->config["key1"]);

        $this->assertEquals("blum", $this->config->key2->sub->subsub);
        $this->assertEquals("blum", $this->config["key2"]["sub"]["subsub"]);
    }
    // }}}

    // {{{ testGlobalValuesNumber()
    public function testGlobalValuesNumber()
    {
        $this->config->setConfigForUrl($this->testConfig, "randomDomain.com");

        $this->assertEquals(1, $this->config->globalKeyNumber);
    }
    // }}}
    // {{{ testGlobalValuesString()
    public function testGlobalValuesString()
    {
        $this->config->setConfigForUrl($this->testConfig, "randomDomain.com");

        $this->assertEquals("global value", $this->config->globalKeyString);
    }
    // }}}
    // {{{ testGlobalValuesArray()
    public function testGlobalValuesArray()
    {
        $this->config->setConfigForUrl($this->testConfig, "randomDomain.com");

        $this->assertEquals("bla", $this->config->globalKeyArray1->key1);
        $this->assertEquals("blub", $this->config->globalKeyArray1->key2);
        $this->assertEquals("bla", $this->config->globalKeyArray2->key1);
        $this->assertEquals("blub", $this->config->globalKeyArray2->key2);
    }
    // }}}

    // {{{ testWildcardUrlWithPathString()
    public function testWildcardUrlWithPathString()
    {
        $this->config->setConfigForUrl($this->testConfig, "randomDomain.com/path/");

        $this->assertEquals("overridden wildcard path", $this->config->globalKeyString);
    }
    // }}}
    // {{{ testWildcardUrlWithPathArray()
    public function testWildcardUrlWithPathArray()
    {
        $this->config->setConfigForUrl($this->testConfig, "randomDomain.com/path/");

        $this->assertEquals("bla", $this->config->globalKeyArray1->key1);
        $this->assertEquals("bla2", $this->config->globalKeyArray2->key1);
    }
    // }}}
    // {{{ testWildcardUrlWithPathAndWildcarCharacterString()
    public function testWildcardUrlWithPathAndWildcarCharacterString()
    {
        $this->config->setConfigForUrl($this->testConfig, "randomDomain.com/path2/");

        $this->assertEquals("overridden character wildcard", $this->config->globalKeyString);
    }
    // }}}

    // {{{ testDeepWildcardString()
    public function testDeepWildcardString()
    {
        $this->config->setConfigForUrl($this->testConfig, "randomDomain.com/path1/path2/path3/path/bla/");

        $this->assertEquals("overridden deep wildcard", $this->config->globalKeyString);
    }
    // }}}
    // {{{ testDomainPathString()
    public function testDomainPathString()
    {
        $this->config->setConfigForUrl($this->testConfig, "domain.com/path/");

        $this->assertEquals("overridden domain path", $this->config->globalKeyString);
    }
    // }}}
    // {{{ testDomainPathArray()
    public function testDomainPathArray()
    {
        $this->config->setConfigForUrl($this->testConfig, "domain.com/path/");

        $this->assertEquals("bla", $this->config->globalKeyArray1->key1);
        $this->assertEquals("bla3", $this->config->globalKeyArray2->key1);
    }
    // }}}

    // {{{ testGetDefaultFromBaseClass()
    public function testGetDefaultFromBaseClass()
    {
        $class = new BaseClassWithDefaults();
        $values = $this->config->getDefaultsFromClass($class);

        $this->assertEquals("base class value", $values->globalKeyString);
        $this->assertEquals("bla", $values->globalKeyArray->key1);
    }
    // }}}
    // {{{ testGetDefaultFromChildClass()
    public function testGetDefaultFromChildClass()
    {
        $class = new ChildClassWithDefaults();
        $values = $this->config->getDefaultsFromClass($class);

        $this->assertEquals("child class value", $values->globalKeyString);
        $this->assertEquals(1, $values->globalKeyNumber);
        $this->assertEquals("bla", $values->globalKeyArray->key1);
    }
    // }}}

    // {{{ resolveBaseUrl()
    /**
     * @brief resolveBaseUrl
     *
     * resolves DEPAGE_BASE for the given server variables in a separate
     * process, since the constant can only be defined once per process
     *
     * @param array $server server variables to set
     *
     * @return string the resolved DEPAGE_BASE
     **/
    protected function resolveBaseUrl(array $server = [])
    {
        $env = [];
        foreach ($server as $key => $value) {
            // the variable name is a fixed identifier, only the value is data
            $env[] = $key . "=" . escapeshellarg((string) $value);
        }

        $cmd = implode(" ", $env) . " "
            . escapeshellarg(PHP_BINARY) . " "
            . escapeshellarg(__DIR__ . "/baseUrl.php") . " domain.com/path/";

        $output = [];
        $exitCode = 0;
        exec($cmd, $output, $exitCode);

        $this->assertSame(0, $exitCode, "baseUrl helper failed to run: " . implode("\n", $output));

        return implode("", $output);
    }
    // }}}

    // {{{ testBaseUrlPlainHttp()
    public function testBaseUrlPlainHttp()
    {
        $this->assertSame("http://domain.com", $this->resolveBaseUrl([
            "HTTP_HOST" => "domain.com",
            "REQUEST_URI" => "/path/",
        ]));
    }
    // }}}
    // {{{ testBaseUrlHttps()
    public function testBaseUrlHttps()
    {
        $this->assertSame("https://domain.com", $this->resolveBaseUrl([
            "HTTP_HOST" => "domain.com",
            "REQUEST_URI" => "/path/",
            "HTTPS" => "on",
        ]));
    }
    // }}}
    // {{{ testBaseUrlHttpsOff()
    public function testBaseUrlHttpsOff()
    {
        // HTTPS=off means a plain http connection
        $this->assertSame("http://domain.com", $this->resolveBaseUrl([
            "HTTP_HOST" => "domain.com",
            "REQUEST_URI" => "/path/",
            "HTTPS" => "off",
        ]));
    }
    // }}}
    // {{{ testBaseUrlForwardedProto()
    public function testBaseUrlForwardedProto()
    {
        // requests from a reverse proxy terminate tls and forward the protocol
        $this->assertSame("https://domain.com", $this->resolveBaseUrl([
            "HTTP_HOST" => "domain.com",
            "REQUEST_URI" => "/path/",
            "HTTP_X_FORWARDED_PROTO" => "https",
        ]));
    }
    // }}}
    // {{{ testBaseUrlForwardedProtoHttp()
    public function testBaseUrlForwardedProtoHttp()
    {
        $this->assertSame("http://domain.com", $this->resolveBaseUrl([
            "HTTP_HOST" => "domain.com",
            "REQUEST_URI" => "/path/",
            "HTTP_X_FORWARDED_PROTO" => "http",
        ]));
    }
    // }}}
    // {{{ testBaseUrlForwardedProtoIgnoredWhenHttps()
    public function testBaseUrlForwardedProtoIgnoredWhenHttps()
    {
        // a direct https connection wins over a forwarded proto header
        $this->assertSame("https://domain.com", $this->resolveBaseUrl([
            "HTTP_HOST" => "domain.com",
            "REQUEST_URI" => "/path/",
            "HTTPS" => "on",
            "HTTP_X_FORWARDED_PROTO" => "http",
        ]));
    }
    // }}}

    // {{{ testUrlSortingShorterFirst()
    public function testUrlSortingShorterFirst()
    {
        // keys of the same length must not be reordered by the comparator,
        // otherwise matching order depends on the internal array order
        $config = new \Depage\Config\Config();
        $config->setConfigForUrl([
            "domain.com/" => [
                'globalKeyString' => "short",
            ],
            "domain.com/a/" => [
                'globalKeyString' => "long",
            ],
        ], "domain.com/a/");

        $this->assertEquals("long", $config->globalKeyString);
    }
    // }}}
    // {{{ testUrlSortingShorterPatternWins()
    public function testUrlSortingShorterPatternWins()
    {
        // urls are sorted ascending by length and applied in order, so the
        // shortest matching pattern is applied last and therefore wins
        $config = new \Depage\Config\Config();
        $config->setConfigForUrl([
            "domain.com/**" => [
                'globalKeyString' => "glob",
            ],
            "domain.com/path/" => [
                'globalKeyString' => "path",
            ],
        ], "domain.com/path/");

        $this->assertEquals("path", $config->globalKeyString);
    }
    // }}}

    // {{{ testConstructor()
    public function testConstructor()
    {
        $config = new \Depage\Config\Config([
            'key' => "value",
        ]);

        $this->assertEquals("value", $config->key);
    }
    // }}}

    // {{{ testToArray()
    public function testToArray()
    {
        $array = [
            'globalKeyNumber' => 1,
            'globalKeyString' => "global value",
            'globalKeyArray1' => [
                'key1' => "bla",
                'key2' => "blub",
            ],
            'globalKeyArray2' => [
                'key1' => "bla",
                'key2' => "blub",
            ],
        ];
        $this->config->setConfig($array);
        $this->assertEquals($array, $this->config->toArray());
    }
    // }}}

    // {{{ testIterator()
    public function testIterator()
    {
        $this->config->setConfig([
            'key1' => "value1",
            'key2' => "value2",
        ]);

        $keys = [];
        $values = [];
        foreach ($this->config as $key => $value) {
            $keys[] = $key;
            $values[] = $value;
        }

        $this->assertSame(["key1", "key2"], $keys);
        $this->assertSame(["value1", "value2"], $values);
    }
    // }}}
    // {{{ testIteratorMethods()
    public function testIteratorMethods()
    {
        $this->config->setConfig([
            'key1' => "value1",
        ]);

        $this->config->rewind();
        $this->assertSame("key1", $this->config->key());
        $this->assertSame("value1", $this->config->current());
        $this->assertTrue($this->config->valid());

        $this->config->next();
        $this->assertFalse($this->config->valid());
    }
    // }}}
    // {{{ testArrayAccess()
    public function testArrayAccess()
    {
        $this->config->setConfig([
            'key1' => "value1",
        ]);

        $this->assertTrue(isset($this->config["key1"]));
        $this->assertFalse(isset($this->config["key2"]));
        $this->assertSame("value1", $this->config["key1"]);
        $this->assertNull($this->config["key2"]);

        unset($this->config["key1"]);
        $this->assertSame("value1", $this->config["key1"]);
    }
    // }}}

    // {{{ testReadOnlyObject()
    public function testReadOnlyObject()
    {
        $array = [
            'key' => "value",
        ];
        $this->config->setConfig($array);

        $this->config->key = "new value";
        $this->assertEquals("value", $this->config->key);
    }
    // }}}
    // {{{ testReadOnlyArray()
    public function testReadOnlyArray()
    {
        $array = [
            'key' => "value",
        ];
        $this->config->setConfig($array);

        $this->config["key"] = "new value 2";
        $this->assertEquals("value", $this->config->key);
    }
    // }}}
    // {{{ testReadConfig()
    /**
     * @brief testReadConfig
     *
     * readConfig() reads the sections from a file and picks the one matching
     * the current url. In the cli the url comes from the DEPAGE_CLI_URL
     * constant, which the cms runner defines and which cannot be defined from
     * within the phpunit process, so this runs in a spawned process.
     *
     * @return  void
     */
    public function testReadConfig()
    {
        $cases = [
            ['domain.com/path/', 'overridden domain path'],
            ['other.com/path/', 'overridden wildcard path'],
            ['other.com/', 'global value'],
            // "-" runs the script without the constant, which a test or a
            // script that does not know the cli url of the cms has. An
            // undefined constant is an Error in php 8.
            ['-', 'global value'],
        ];

        foreach ($cases as [$url, $expected]) {
            $output = [];
            $exit = 0;

            $command = sprintf(
                'php %s %s 2>&1',
                escapeshellarg(__DIR__ . '/readConfig.php'),
                escapeshellarg($url),
            );

            exec($command, $output, $exit);

            $this->assertSame(0, $exit, "readConfig() failed for the url '$url': " . implode("\n", $output));
            $this->assertSame($expected, implode('', $output), "the section for '$url'");
        }
    }
    // }}}
}

/* vim:set ft=php sw=4 sts=4 fdm=marker et : */
