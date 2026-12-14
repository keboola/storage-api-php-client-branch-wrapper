<?php

declare(strict_types=1);

namespace Keboola\StorageApiBranch\Tests;

use Keboola\StorageApiBranch\Factory\AuthType;
use Keboola\StorageApiBranch\StorageApiToken;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class StorageApiTokenTest extends TestCase
{
    public function testAccessors(): void
    {
        $token = new StorageApiToken(
            [
                'id' => '123',
                'description' => 'token description',
                'canManageBuckets' => true,
                'canManageTokens' => false,
                'canCreateJobs' => true,
                'owner' => [
                    'id' => '456',
                    'name' => 'my project',
                    'features' => ['foo', 'bar'],
                    'payAsYouGo' => [
                        'purchasedCredits' => 1.23,
                    ],
                    'fileStorageProvider' => 'aws',
                    'defaultBackend' => 'snowflake',
                    'isBYODB' => true,
                ],
                'admin' => [
                    'samlParameters' => [
                        'userId' => '789',
                    ],
                    'role' => 'admin',
                    'id' => '246',
                ],
                'componentAccess' => ['keboola.component'],
            ],
            'tokenValue',
            AuthType::STORAGE_TOKEN,
        );

        self::assertSame('123', $token->getTokenId());
        self::assertSame('tokenValue', $token->getTokenValue());
        self::assertSame('456', $token->getProjectId());
        self::assertSame(['foo', 'bar'], $token->getFeatures());
        self::assertTrue($token->hasFeature('foo'));
        self::assertFalse($token->hasFeature('baz'));
        self::assertSame(1.23, $token->getPayAsYouGoPurchasedCredits());
        self::assertSame('789', $token->getSamlUserId());
        self::assertSame('aws', $token->getFileStorageProvider());
        self::assertSame('my project', $token->getProjectName());
        self::assertSame('token description', $token->getTokenDesc());
        self::assertSame('admin', $token->getRole());
        self::assertSame('246', $token->getUserId());
        self::assertSame(['admin'], $token->getRoles());
        self::assertSame(['keboola.component'], $token->getAllowedComponents());
        self::assertSame(['canManageBuckets', 'canCreateJobs'], $token->getPermissions());
        self::assertTrue($token->isAdminToken());
        self::assertSame('snowflake', $token->getProjectBackend());
        self::assertTrue($token->isBYODB());

        self::assertSame(
            [
                'id' => '123',
                'description' => 'token description',
                'canManageBuckets' => true,
                'canManageTokens' => false,
                'canCreateJobs' => true,
                'owner' => [
                    'id' => '456',
                    'name' => 'my project',
                    'features' => ['foo', 'bar'],
                    'payAsYouGo' => [
                        'purchasedCredits' => 1.23,
                    ],
                    'fileStorageProvider' => 'aws',
                    'defaultBackend' => 'snowflake',
                    'isBYODB' => true,
                ],
                'admin' => [
                    'samlParameters' => [
                        'userId' => '789',
                    ],
                    'role' => 'admin',
                    'id' => '246',
                ],
                'componentAccess' => ['keboola.component'],
            ],
            $token->getTokenInfo(),
        );

        $token = new StorageApiToken([], 'tokenValue', AuthType::STORAGE_TOKEN);
        self::assertFalse($token->isAdminToken());
    }

    public function testAccessorsTypeZealous(): void
    {
        $token = new StorageApiToken(
            [
                'id' => 123,
                'description' => 'token description',
                'canCreateJobs' => true,
                'canManageBuckets' => true,
                'youcanttouchthis' => true,
                'canManageBuckets"' => true,
                'owner' => [
                    'id' => 456,
                    'name' => 'my project',
                    'payAsYouGo' => [
                        'purchasedCredits' => 1,
                    ],
                    'defaultBackend' => 'snowflake',
                ],
                'admin' => [
                    'samlParameters' => [
                        'userId' => 789,
                    ],
                    'id' => '246',
                ],
            ],
            'tokenValue',
            AuthType::STORAGE_TOKEN,
        );

        self::assertSame(['canCreateJobs', 'canManageBuckets'], $token->getPermissions());
        self::assertSame('123', $token->getTokenId());
        self::assertSame('456', $token->getProjectId());
        self::assertSame(1.0, $token->getPayAsYouGoPurchasedCredits());
        self::assertSame('789', $token->getSamlUserId());
    }

    public function testPurchasedCreditsMissing(): void
    {
        $token = new StorageApiToken(
            [
                'id' => 123,
                'description' => 'token description',
                'owner' => [
                    'id' => 456,
                    'name' => 'my project',
                ],
            ],
            'tokenValue',
            AuthType::STORAGE_TOKEN,
        );

        self::assertSame(0.0, $token->getPayAsYouGoPurchasedCredits());
    }

    public function testNoRoles(): void
    {
        $token = new StorageApiToken(
            [
                'id' => '123',
                'description' => 'token description',
                'owner' => [
                    'id' => '456',
                    'name' => 'my project',
                    'features' => ['foo', 'bar'],
                    'payAsYouGo' => [
                        'purchasedCredits' => 1.23,
                    ],
                    'fileStorageProvider' => 'aws',
                    'defaultBackend' => 'snowflake',
                ],
                'admin' => [
                    'samlParameters' => [
                        'userId' => '789',
                    ],
                    'id' => '246',
                ],
            ],
            'tokenValue',
            AuthType::STORAGE_TOKEN,
        );

        self::assertNull($token->getRole());
        self::assertSame([], $token->getRoles());
    }

    public function testNoComponentAccessLimits(): void
    {
        $token = new StorageApiToken(
            [
                'id' => '123',
                'owner' => [
                    'id' => '456',
                    'name' => 'my project',
                    'features' => [],
                ],
                'componentAccess' => [],
            ],
            'tokenValue',
            AuthType::STORAGE_TOKEN,
        );

        self::assertSame([], $token->getAllowedComponents());
    }

    public function testAllComponentAccessLimits(): void
    {
        $token = new StorageApiToken(
            [
                'id' => '123',
                'owner' => [
                    'id' => '456',
                    'name' => 'my project',
                    'features' => [],
                ],
            ],
            'tokenValue',
            AuthType::STORAGE_TOKEN,
        );

        self::assertSame(null, $token->getAllowedComponents());
    }

    public function testSamlNotSet(): void
    {
        $token = new StorageApiToken(
            [
                'id' => '123',
                'description' => 'token description',
                'owner' => [
                    'id' => '456',
                    'name' => 'my project',
                    'features' => ['foo', 'bar'],
                    'payAsYouGo' => [
                        'purchasedCredits' => 1.23,
                    ],
                    'fileStorageProvider' => 'aws',
                    'defaultBackend' => 'snowflake',
                ],
                'admin' => [
                    'id' => '246',
                ],
            ],
            'tokenValue',
            AuthType::STORAGE_TOKEN,
        );

        self::assertNull($token->getSamlUserId());
    }

    public function testOrganizationId(): void
    {
        $token = new StorageApiToken(['organization' => ['id' => 135]], 'tokenValue', AuthType::STORAGE_TOKEN);
        self::assertSame('135', $token->getOrganizationId());

        $token = new StorageApiToken(['organization' => ['id' => '135']], 'tokenValue', AuthType::STORAGE_TOKEN);
        self::assertSame('135', $token->getOrganizationId());
    }

    public function testOrganizationIdNotSet(): void
    {
        $token = new StorageApiToken([], 'tokenValue', AuthType::STORAGE_TOKEN);
        self::assertNull($token->getOrganizationId());
    }

    /**
     * @return iterable<string, array{array<string, mixed>, bool, bool, ?string}>
     */
    public static function customRoleTokenPayloadProvider(): iterable
    {
        $owner = ['id' => '456', 'name' => 'my project', 'features' => []];

        yield 'master token' => [
            [
                'id' => '1',
                'isCustomRoleToken' => false,
                'owner' => $owner,
                'admin' => ['id' => '246', 'role' => 'admin'],
            ],
            false,
            true,
            'admin',
        ];
        yield 'limited token' => [
            ['id' => '2', 'isCustomRoleToken' => false, 'canManageBuckets' => true, 'owner' => $owner],
            false,
            false,
            null,
        ];
        yield 'token of a custom role' => [
            ['id' => '3', 'isCustomRoleToken' => true, 'canManageBuckets' => true, 'owner' => $owner],
            true,
            false,
            null,
        ];
        yield 'payload without the field' => [
            ['id' => '4', 'owner' => $owner],
            false,
            false,
            null,
        ];
        yield 'non-boolean value is not a mark' => [
            ['id' => '5', 'isCustomRoleToken' => 'true', 'owner' => $owner],
            false,
            false,
            null,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     * @dataProvider customRoleTokenPayloadProvider
     */
    public function testCustomRoleTokenMark(array $payload, bool $isMarked, bool $isAdmin, ?string $role): void
    {
        $token = new StorageApiToken($payload, 'tokenValue', AuthType::STORAGE_TOKEN);

        self::assertSame($isMarked, $token->isCustomRoleToken());
        self::assertSame($isAdmin, $token->isAdminToken());
        self::assertSame($role, $token->getRole());
        self::assertSame($role === null ? [] : [$role], $token->getRoles());
        self::assertNotContains('isCustomRoleToken', $token->getPermissions());
    }

    public function testExplicitBearerTokenType(): void
    {
        $token = new StorageApiToken(['id' => '1'], 'oauth-value', AuthType::BEARER);

        self::assertSame(AuthType::BEARER, $token->getTokenType());
    }

    public function testExplicitStorageTokenType(): void
    {
        $token = new StorageApiToken(['id' => '1'], 'legacy-value', AuthType::STORAGE_TOKEN);

        self::assertSame(AuthType::STORAGE_TOKEN, $token->getTokenType());
    }

    public function testTokenTypeConstructorArgumentIsRequired(): void
    {
        $constructor = (new ReflectionClass(StorageApiToken::class))->getConstructor();
        self::assertNotNull($constructor);

        self::assertSame(3, $constructor->getNumberOfParameters());
        self::assertSame(3, $constructor->getNumberOfRequiredParameters());
    }
}
