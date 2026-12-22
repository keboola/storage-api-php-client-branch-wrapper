# Storage API PHP Client Branch Wrapper

> This repository is a read-only copy. Keboola develops the library in a private monorepo and publishes it here, so changes are made there and pull requests here are not merged.

This is a wrapper for encapsulating Client and BranchAwareClient of [Storage API PHP Client](https://github.com/keboola/storage-api-php-client).

## Installation

    composer require keboola/storage-api-php-client-branch-wrapper
    
## Usage

Create client instance and use it in wrapper instance:

```php 
$clientOptions = ClientOptions('http://xxx.com', '1234-XXXX', '123');
$clientWrapper = new ClientWrapper($clientOptions);
$branchClient = $clietnWrapper->getBranchClient();
```

Client options refer to the options of the [Storage API Client constructor](https://github.com/keboola/storage-api-php-client/blob/b4cef10b1018d5b4cac06c9d541e790930fa437a/src/Keboola/StorageApi/Client.php#L102).

## Development

Create a test Keboola Connection project and set the `TEST_STORAGE_API_URL` and `TEST_STORAGE_API_TOKEN` environment variables.
Use a master token: the tests create and delete development branches.

Run the tests and the other checks with:

    docker compose run --rm dev bash -c 'composer install && composer ci'

## License

MIT licensed, see [LICENSE](./LICENSE) file.
