# LogoutActions

Mediawiki extension.

## Description

* Run actions defined in _extension.json_ on logout.
* Version 0.1

## Installation

* Make sure you have MediaWiki 1.39+ installed.
* Download and place the extension to your /extensions/ folder.
* Update parameters in _extension.json_.
* Add the following code to your LocalSettings.php: 

```php
wfLoadExtension( 'LogoutActions' );
```

## Configuration

Edit config section of _extension.json_.

```php
"fireURL":
	[
		"url1",
		"url2"
	]
```

## Internationalization

This extension is available in English and Czech language. For other languages, just edit files in /i18n/ folder.

## Release Notes

## Authors and license

* [Josef Martiňák](https://www.wikiskripta.eu/w/User:Josmart)
* MIT License, Copyright (c) 2023 First Faculty of Medicine, Charles University
