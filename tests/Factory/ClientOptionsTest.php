<?php

declare(strict_types=1);

namespace Keboola\StorageApiBranch\Tests\Factory;

use InvalidArgumentException;
use Keboola\StorageApi\ClientException;
use Keboola\StorageApi\Options\BackendConfiguration;
use Keboola\StorageApiBranch\Factory\AuthType;
use Keboola\StorageApiBranch\Factory\ClientOptions;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class ClientOptionsTest extends TestCase
{
    public function testConstructor(): void
    {
        $retryFunction = function () {
        };
        $logger = new NullLogger();
        $backendConfiguration = new BackendConfiguration('123-transformation', 'small');
        $clientOptions = new ClientOptions(
            'http://dummy',
            'token',
            'branchId',
            'runId',
            $logger,
            'ua',
            42,
            24,
            false,
            $retryFunction,
            $backendConfiguration,
            true,
            false,
        );

        self::assertSame('http://dummy', $clientOptions->getUrl());
        self::assertSame('token', $clientOptions->getToken());
        self::assertSame('branchId', $clientOptions->getBranchId());
        self::assertSame('runId', $clientOptions->getRunId());
        self::assertSame($logger, $clientOptions->getLogger());
        self::assertSame('ua', $clientOptions->getUserAgent());
        self::assertSame(42, $clientOptions->getBackoffMaxTries());
        self::assertSame(24, $clientOptions->getAwsRetries());
        self::assertSame(false, $clientOptions->getAwsDebug());
        self::assertSame($retryFunction, $clientOptions->getJobPollRetryDelay());
        self::assertSame($backendConfiguration, $clientOptions->getBackendConfiguration());
        self::assertSame(true, $clientOptions->useBranchStorage());
        self::assertFalse($clientOptions->getRetryOnMaintenance());
    }

    public function testAccessors(): void
    {
        $retryFunction = function () {
        };
        $logger = new NullLogger();
        $backendConfiguration = new BackendConfiguration('123-transformation', 'small');
        $clientOptions = new ClientOptions();

        self::assertNull($clientOptions->getUrl());
        self::assertNull($clientOptions->getToken());
        self::assertNull($clientOptions->getBranchId());
        self::assertNull($clientOptions->getRunId());
        self::assertNull($clientOptions->getLogger());
        self::assertNull($clientOptions->getUserAgent());
        self::assertNull($clientOptions->getBackoffMaxTries());
        self::assertNull($clientOptions->getAwsRetries());
        self::assertNull($clientOptions->getAwsDebug());
        self::assertNull($clientOptions->getJobPollRetryDelay());
        self::assertNull($clientOptions->getBackendConfiguration());
        self::assertNull($clientOptions->useBranchStorage());
        self::assertNull($clientOptions->getRetryOnMaintenance());

        $clientOptions->setUrl('http://dummy');
        $clientOptions->setToken('token');
        $clientOptions->setBranchId('branchId');
        $clientOptions->setRunId('runId');
        $clientOptions->setLogger($logger);
        $clientOptions->setUserAgent('ua');
        $clientOptions->setBackoffMaxTries(42);
        $clientOptions->setAwsRetries(24);
        $clientOptions->setAwsDebug(false);
        $clientOptions->setJobPollRetryDelay($retryFunction);
        $clientOptions->setBackendConfiguration($backendConfiguration);
        $clientOptions->setUseBranchStorage(true);
        $clientOptions->setRetryOnMaintenance(true);

        self::assertSame('http://dummy', $clientOptions->getUrl());
        self::assertSame('token', $clientOptions->getToken());
        self::assertSame('branchId', $clientOptions->getBranchId());
        self::assertSame('runId', $clientOptions->getRunId());
        self::assertEquals($logger, $clientOptions->getLogger());
        self::assertSame('ua', $clientOptions->getUserAgent());
        self::assertSame(42, $clientOptions->getBackoffMaxTries());
        self::assertSame(24, $clientOptions->getAwsRetries());
        self::assertSame(false, $clientOptions->getAwsDebug());
        self::assertEquals($retryFunction, $clientOptions->getJobPollRetryDelay());
        self::assertSame($backendConfiguration, $clientOptions->getBackendConfiguration());
        self::assertSame(true, $clientOptions->useBranchStorage());
        self::assertTrue($clientOptions->getRetryOnMaintenance());
    }

    public function testSetInvalidUrl(): void
    {
        $clientOptions = new ClientOptions();
        $this->expectExceptionMessage('Value "boo" is invalid: Storage API URL is not valid.');
        $this->expectException(ClientException::class);
        $this->expectExceptionCode(0);
        $clientOptions->setUrl('boo');
    }

    public function testInvalidUrlConstruct(): void
    {
        $this->expectExceptionMessage('Value "boo" is invalid: Storage API URL is not valid.');
        $this->expectException(ClientException::class);
        $this->expectExceptionCode(0);
        new ClientOptions('boo');
    }

    public function testAddValuesFrom(): void
    {
        $retryFunction = function () {
        };
        $backendConfiguration = new BackendConfiguration('123-transformation', 'small');
        $logger = new NullLogger();
        $retryFunction2 = function () {
        };
        $backendConfiguration2 = new BackendConfiguration('123-transformation', 'small');
        $clientOptions1 = new ClientOptions(
            'http://dummy',
            'token',
            'branchId',
            'runId',
            $logger,
            'ua',
            42,
            24,
            false,
            $retryFunction,
            $backendConfiguration,
            false,
            false,
        );
        $clientOptions2 = new ClientOptions(
            'http://dummy2',
            'token2',
            'branchId2',
            'runId2',
            $logger,
            'ua2',
            422,
            242,
            true,
            $retryFunction2,
            $backendConfiguration2,
            true,
            true,
        );
        $clientOptions1->addValuesFrom($clientOptions2);
        self::assertSame('http://dummy2', $clientOptions1->getUrl());
        self::assertSame('token2', $clientOptions1->getToken());
        self::assertSame('branchId2', $clientOptions1->getBranchId());
        self::assertSame('runId2', $clientOptions1->getRunId());
        self::assertSame($logger, $clientOptions1->getLogger());
        self::assertSame('ua2', $clientOptions1->getUserAgent());
        self::assertSame(422, $clientOptions1->getBackoffMaxTries());
        self::assertSame(242, $clientOptions1->getAwsRetries());
        self::assertSame(true, $clientOptions1->getAwsDebug());
        self::assertSame($retryFunction2, $clientOptions1->getJobPollRetryDelay());
        self::assertSame($backendConfiguration2, $clientOptions1->getBackendConfiguration());
        self::assertSame(true, $clientOptions1->useBranchStorage());
        self::assertTrue($clientOptions1->getRetryOnMaintenance());

        $clientOptions3 = new ClientOptions();
        $clientOptions1->addValuesFrom($clientOptions3);
        self::assertSame('http://dummy2', $clientOptions1->getUrl());
        self::assertSame('token2', $clientOptions1->getToken());
        self::assertSame('branchId2', $clientOptions1->getBranchId());
        self::assertSame('runId2', $clientOptions1->getRunId());
        self::assertSame($logger, $clientOptions1->getLogger());
        self::assertSame('ua2', $clientOptions1->getUserAgent());
        self::assertSame(422, $clientOptions1->getBackoffMaxTries());
        self::assertSame(242, $clientOptions1->getAwsRetries());
        self::assertSame(true, $clientOptions1->getAwsDebug());
        self::assertSame($retryFunction2, $clientOptions1->getJobPollRetryDelay());
        self::assertSame($backendConfiguration2, $clientOptions1->getBackendConfiguration());
        self::assertSame(true, $clientOptions1->useBranchStorage());
        self::assertTrue($clientOptions1->getRetryOnMaintenance());
    }

    public function testGetClientConstructOptions(): void
    {
        $retryFunction = function () {
        };
        $logger = new NullLogger();
        $backendConfiguration = new BackendConfiguration('123-transformation', 'small');
        $clientOptions = new ClientOptions(
            'http://dummy',
            'token',
            'branchId',
            'runId',
            $logger,
            'ua',
            42,
            24,
            false,
            $retryFunction,
            $backendConfiguration,
            false,
            false,
            AuthType::STORAGE_TOKEN,
        );
        self::assertEquals(
            [
                'url' => 'http://dummy',
                'userAgent' => 'ua',
                'token' => 'token',
                'backoffMaxTries' => 42,
                'retryOnMaintenance' => false,
                'awsRetries' => 24,
                'awsDebug' => false,
                'logger' => $logger,
                'jobPollRetryDelay' => $retryFunction,
                'authType' => AuthType::STORAGE_TOKEN->value,
            ],
            $clientOptions->getClientConstructOptions(),
        );
    }

    public function testGetClientConstructOptionsWithoutAuthTypeThrows(): void
    {
        $clientOptions = new ClientOptions(url: 'http://dummy', token: 'token');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('A Storage client requires an authType when a token is set.');

        $clientOptions->getClientConstructOptions();
    }

    public function testGetClientConstructOptionsWithAuthTypeReturnsAuthType(): void
    {
        $clientOptions = new ClientOptions(url: 'http://dummy', token: 'token', authType: AuthType::BEARER);

        $constructOptions = $clientOptions->getClientConstructOptions();

        self::assertSame(AuthType::BEARER->value, $constructOptions['authType']);
    }

    public function testGetClientConstructOptionsWithoutTokenDoesNotThrow(): void
    {
        $clientOptions = new ClientOptions(url: 'http://dummy');

        $constructOptions = $clientOptions->getClientConstructOptions();

        self::assertNull($constructOptions['authType']);
    }

    public function testProjectIdAccessors(): void
    {
        $clientOptions = new ClientOptions();
        self::assertNull($clientOptions->getProjectId());

        $clientOptions->setProjectId(123);
        self::assertSame(123, $clientOptions->getProjectId());

        $clientOptions->setProjectId(null);
        self::assertNull($clientOptions->getProjectId());

        $clientOptions = new ClientOptions(
            url: 'http://dummy',
            token: 'token',
            authType: AuthType::BEARER,
            projectId: 456,
        );
        self::assertSame(456, $clientOptions->getProjectId());
    }

    public function testGetClientConstructOptionsForwardsProjectIdWhenSet(): void
    {
        $clientOptions = new ClientOptions(
            url: 'http://dummy',
            token: 'token',
            authType: AuthType::BEARER,
            projectId: 123,
        );

        $constructOptions = $clientOptions->getClientConstructOptions();

        self::assertSame(123, $constructOptions['projectId']);
        self::assertSame(AuthType::BEARER->value, $constructOptions['authType']);
    }

    public function testGetClientConstructOptionsOmitsProjectIdWhenNull(): void
    {
        $clientOptions = new ClientOptions(
            url: 'http://dummy',
            token: 'token',
            authType: AuthType::BEARER,
        );

        $constructOptions = $clientOptions->getClientConstructOptions();

        self::assertArrayNotHasKey('projectId', $constructOptions);
    }

    public function testAddValuesFromMergesProjectId(): void
    {
        $clientOptions1 = new ClientOptions(projectId: 123);
        $clientOptions2 = new ClientOptions();
        $clientOptions1->addValuesFrom($clientOptions2);
        self::assertSame(123, $clientOptions1->getProjectId());

        $clientOptions1 = new ClientOptions();
        $clientOptions2 = new ClientOptions(projectId: 456);
        $clientOptions1->addValuesFrom($clientOptions2);
        self::assertSame(456, $clientOptions1->getProjectId());
    }

    public function testSetProjectIdRejectsNonPositiveValues(): void
    {
        $clientOptions = new ClientOptions();

        foreach ([0, -1] as $invalidProjectId) {
            try {
                $clientOptions->setProjectId($invalidProjectId);
                self::fail('Expected InvalidArgumentException for projectId ' . $invalidProjectId);
            } catch (InvalidArgumentException $e) {
                self::assertSame('projectId must be a positive integer.', $e->getMessage());
            }
        }
    }

    public function testConstructorRejectsNonPositiveProjectId(): void
    {
        foreach ([0, -1] as $invalidProjectId) {
            try {
                new ClientOptions(projectId: $invalidProjectId);
                self::fail('Expected InvalidArgumentException for projectId ' . $invalidProjectId);
            } catch (InvalidArgumentException $e) {
                self::assertSame('projectId must be a positive integer.', $e->getMessage());
            }
        }
    }
}
