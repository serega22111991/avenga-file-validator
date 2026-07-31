# Multi-Tenant Document Validation Component

## Description

This component provides validation for a multi-tenant document processing platform.

### Brief design reasoning

* Main Class is FileValidator - validate documents, using different rules, which implements RuleInterface
* To store data, using InMemoryStorage, which implements StorageServiceInterface, so it would be easy to change on other store
* Integration script run CliApp, where validation process is present

## Requirements

* 1 PHP 8.2 or higher
* Composer
* xdebug (if need to run tests with coverage)

## How to Plug project

* clone the project
* composer install

## How to Run
* php script.php - run integration script, echo result in console
* "./vendor/bin/phpunit tests " - run tests
* "XDEBUG_MODE=coverage ./vendor/bin/phpunit --coverage-html coverage-report"  - run test and create folder "coverage-report" with project test coverage (Functions and Methods coverage 73.33%)

