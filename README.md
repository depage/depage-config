# depage-config

**A read-only configuration class.**

depage-config reads a PHP configuration file and picks the section that
matches the current request. The file is a plain array keyed by URL, so one
file can describe the settings of every host, subdirectory and path pattern of
an application.

## Features

- **Read only.** Once the configuration is loaded it cannot be changed by
  accident: `$config->foo` reads, `$config->foo = bar` does not.
- **Per URL sections.** The file is an array keyed by URL patterns; the section
  matching the current request wins.
- **Simple URL patterns.** `*` matches anything, `?` a single character, and a
  pattern without a host matches the path only.
- **Longest pattern wins.** Patterns are sorted by length before matching, so a
  specific section overrides a general one.
- **Inheritance.** A section may set `"base" => "inherit"` to keep the base of
  the section it is nested in.
- **ArrayAccess and Iterator.** Iterate over the settings or read them with
  `$config['foo']`.
- **Defaults from a class.** `getDefaultsFromClass()` collects the `$config`
  property of an object, so a class can carry its own defaults.

## Requirements

- **PHP >= 8.3**

## Installation

```sh
composer require depage/config
```

## Usage

A configuration file returns an array keyed by URL:

```php
// conf/config.php
return [
    'www.example.com' => [
        'base' => 'www.example.com',
        'theme' => 'default',
    ],
    'blog.example.com' => [
        'base' => 'example.com',
        'theme' => 'blog',
    ],
];
```

Read it and use it:

```php
use Depage\Config\Config;

$config = new Config();
$config->readConfig(__DIR__ . '/conf/config.php');

echo $config->theme;          // "default" on www.example.com
echo $config->base;           // "www.example.com"

// the same value, as an array access
echo $config['theme'];

// every setting as an array
print_r($config->toArray());
```

A section is matched against the full url of the request, `host` and path
together, so the key of a section usually ends with the path it applies to.
The patterns are:

| Pattern | Matches |
|---|---|
| `*` | any characters except `/` |
| `**` | any characters, including `/` |
| `?` | a single character except `/` |

The longest pattern wins, so a specific section overrides a general one:

```php
return [
    'www.example.com**' => ['theme' => 'default'],
    'www.example.com/blog**' => ['theme' => 'blog'],
];
```

`setConfigForUrl()` takes the same array and a url, which is what a test uses
to check a section without pretending to be a request:

```php
$config = new Config();
$config->setConfigForUrl(
    ['www.example.com**' => ['theme' => 'default']],
    'www.example.com/',
);

echo $config->theme;          // "default"
```

In the CLI there is no request, so the url is read from the `DEPAGE_CLI_URL`
constant. A caller that does not know it may leave it undefined; the empty url
is used then.

```php
define('DEPAGE_CLI_URL', 'blog.example.com/');
```

A configuration can also be set directly, which is what a test or an
installation routine does:

```php
$config = new Config();
$config->setConfig(['theme' => 'blog', 'base' => 'example.com']);

echo $config->theme;          // "blog"
```

## Development

```sh
make test       # run the PHPUnit test suite
make cs         # check the code style
make compat     # check the PHP version compatibility
make doc        # generate the API documentation
```

## License (dual)

- GPL-2.0: <https://www.gnu.org/licenses/gpl-2.0.html>
- MIT: <https://opensource.org/licenses/MIT>