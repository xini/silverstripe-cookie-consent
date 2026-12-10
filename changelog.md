# Changelog

All notable changes to this project will be documented in this file.

This project adheres to [Semantic Versioning](http://semver.org/).

## [5.4.0]

* add 'accept all' and 'reject all' buttons to cookie policy form

## [5.3.1]

* update frontend dependencies

## [5.3.0]

* upgrade frontend build to vite 8, clean up dependencies

## [5.2.2]

* fix form override

## [5.2.1]

* fix consent retrieval when behind CDN

## [5.2.0]

* use buttons instead of links in popup

## [5.1.0]

* add ability to use CDN geolocation header for consent targeting
* add opt-out and do-not-sell popups for configured countries
* adhere to global privacy control header
* extend CookieConset cookie default expiry from 2 to 12 months
* fix removal of cookies if consent is withdrawn

## [5.0.0]

* upgrade to Silverstripe 6

## [4.0.0]

* change frontend build to vite
* split js into separate requirement instead of inline script
* improve saving of cookie consent settings when additional acceptance buttons are used for e.g. embeds

## [3.12.2]

* fix check for persistance cookie, making sure that locale is still written to session

## [3.12.1]

* fix wording of necessary cookie buttons

## [3.12.0]

* add consent data to emitted updateCookieConsent js event

## [3.11.1]

* urldecode value received via http header

## [3.11.0]

* determine consent settings using http header, useful when site is behind a CDN and cookies are being replaced by headers

## [3.10.3]

* only check for cookie setting if cookie persistance is enabled

## [3.10.2]

* fix setting multiple cookies when updating consent through the form

## [3.10.1]

* fix missing class when fluent is not installed: only define middleware class if fluent class exists

## [3.10.0]

* Set "FluentLocale" cookie only when user has accepted the necessary cookies (thanks to @moritz-sauer-13)

## [3.9.1]

* fix formatting

## [3.9.0]

* update default texts for cookie policy page and cookie categories after external review

## [3.8.0]

* fail silently and log error instead of throwing exception when checked cookie category is not defined

## [3.7.5]

* change wording of 'Accept necessary cookies' to 'Necessary cookies only'

## [3.7.4]

* improve removal of cookies when consent is withdrawn, covering cookies for higher level domains and cookies configured as wildcards (e.g. Google Analytics _ga_* cookies)

## [3.7.3]

* return empty array for CookieConsent::getConsent() if no consent has been given yet

## [3.7.2]

* fix gridfield config extension hook

## [3.7.1]

* fix redirect after form submit to update cookies for additional hosts

## [3.7.0]

* add setting of consent cookies for all hosts allowed through SS_ALLOWED_HOSTS config

## [3.6.0]

* wait for DOMContentLoaded before attaching acceptance event in case custom links have been added to dom

## [3.5.0]

* update frontend dependencies to gulp 5

## [3.4.1]

* fix typos in language files
* fix p in span tags in field content

## [3.4.0]

* simplify popup if only necessary cookies are configured

## [3.3.1]

* fix links in de and fr translations

## [3.3.0]

* add fluent config

## [3.2.5]

* fix styles of cookie checkboxes

## [3.2.4]

* fix PHP 8.1 deprecation warning

## [3.2.3]

* fix styles

## [3.2.2]

* fix heading level in popup

## [3.2.1]

* fix missing request variable

## [3.2.0]

* set cookie via js, fire js event

## [3.1.0]

* add xhr requests for accepting cookies

## [3.0.0]

* update for Silverstripe 5

## [2.2.0]

* add button to accept necessary cookies only
* update dependencies

## [2.1.2]

* update dependencies

## [2.1.1]

* fix german translation key for cookie form

## [2.1.0]

* hide popup using js if cookie is present. Necessary if page is cached.
* update dependencies

## [2.0.0]

rebuild most of the module using https://github.com/TheBnl/silverstripe-cookie-consent for inspiration:
* list individual cookies on cookie policy page
* add form to accept different cookie categories
* add translations

## [1.0.1]

* update dependencies
* update default texts
* fix check for existing cookie groups

## [1.0.0]

* initial release
