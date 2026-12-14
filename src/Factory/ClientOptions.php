<?php

declare(strict_types=1);

namespace Keboola\StorageApiBranch\Factory;

use Closure;
use InvalidArgumentException;
use Keboola\StorageApi\ClientException;
use Keboola\StorageApi\Options\BackendConfiguration;
use Psr\Log\LoggerInterface;
use SensitiveParameter;
use Symfony\Component\Validator\Constraints\Url;
use Symfony\Component\Validator\Validation;

class ClientOptions
{
    public function __construct(
        private ?string $url = null,
        #[SensitiveParameter] private ?string $token = null,
        private ?string $branchId = null,
        private ?string $runId = null,
        private ?LoggerInterface $logger = null,
        private ?string $userAgent = null,
        private ?int $backoffMaxTries = null,
        private ?int $awsRetries = null,
        private ?bool $awsDebug = null,
        private ?Closure $jobPollRetryDelay = null,
        private ?BackendConfiguration $backendConfiguration = null,
        private ?bool $useBranchStorage = null,
        private ?bool $retryOnMaintenance = null,
        private ?AuthType $authType = null,
        private ?int $projectId = null,
    ) {
        $this->setUrl($url); // call to validate URL
        $this->setProjectId($projectId); // call to validate projectId
    }

    public function getClientConstructOptions(): array
    {
        if ($this->token !== null && $this->authType === null) {
            throw new InvalidArgumentException(
                'A Storage client requires an authType when a token is set. Set authType explicitly '
                . '(AuthType::STORAGE_TOKEN for legacy Storage tokens, AuthType::BEARER for OAuth bearer tokens).',
            );
        }

        $options = [
            'url' => $this->getUrl(),
            'userAgent' => $this->getUserAgent(),
            'token' => $this->getToken(),
            'backoffMaxTries' => $this->getBackoffMaxTries(),
            'retryOnMaintenance' => $this->getRetryOnMaintenance(),
            'awsRetries' => $this->getAwsRetries(),
            'awsDebug' => $this->getAwsDebug(),
            'logger' => $this->getLogger(),
            'jobPollRetryDelay' => $this->getJobPollRetryDelay(),
            'authType' => $this->getAuthType()?->value,
        ];
        if ($this->projectId !== null) {
            // Sent as X-KBC-ProjectId on every request when authType is bearer. Only added when
            // set, so the construct options are identical to before when no projectId is
            // configured. Older storage-api-client versions ignore the key.
            $options['projectId'] = $this->projectId;
        }
        return $options;
    }

    public function addValuesFrom(ClientOptions $clientOptions): void
    {
        $this->url = $clientOptions->getUrl() ?? $this->url;
        $this->token = $clientOptions->getToken() ?? $this->token;
        $this->branchId = $clientOptions->getBranchId() ?? $this->branchId;
        $this->runId = $clientOptions->getRunId() ?? $this->runId;
        $this->logger = $clientOptions->getLogger() ?? $this->logger;
        $this->userAgent = $clientOptions->getUserAgent() ?? $this->userAgent;
        $this->backoffMaxTries = $clientOptions->getBackoffMaxTries() ?? $this->backoffMaxTries;
        $this->retryOnMaintenance = $clientOptions->getRetryOnMaintenance() ?? $this->retryOnMaintenance;
        $this->awsRetries = $clientOptions->getAwsRetries() ?? $this->awsRetries;
        $this->awsDebug = $clientOptions->getAwsDebug() ?? $this->awsDebug;
        $this->jobPollRetryDelay = $clientOptions->getJobPollRetryDelay() ?? $this->jobPollRetryDelay;
        $this->backendConfiguration = $clientOptions->getBackendConfiguration() ?? $this->backendConfiguration;
        $this->useBranchStorage = $clientOptions->useBranchStorage() ?? $this->useBranchStorage;
        $this->authType = $clientOptions->getAuthType() ?? $this->authType;
        $this->projectId = $clientOptions->getProjectId() ?? $this->projectId;
    }

    public function setUrl(?string $url): ClientOptions
    {
        if ($url !== null) {
            $validator = Validation::createValidator();
            $errors = $validator->validate(
                $url,
                [new Url(message: 'Storage API URL is not valid.', requireTld: false)],
            );
            if ($errors->count() !== 0) {
                throw new ClientException(
                    'Value "' . $errors->get(0)->getInvalidValue() . '" is invalid: ' . $errors->get(0)->getMessage(),
                );
            }
        }
        $this->url = $url;
        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setToken(#[SensitiveParameter] ?string $token): ClientOptions
    {
        $this->token = $token;
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setUserAgent(?string $userAgent): ClientOptions
    {
        $this->userAgent = $userAgent;
        return $this;
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function setBackoffMaxTries(?int $backoffMaxTries): ClientOptions
    {
        $this->backoffMaxTries = $backoffMaxTries;
        return $this;
    }

    public function getBackoffMaxTries(): ?int
    {
        return $this->backoffMaxTries;
    }

    public function setAwsRetries(?int $awsRetries): ClientOptions
    {
        $this->awsRetries = $awsRetries;
        return $this;
    }

    public function getAwsRetries(): ?int
    {
        return $this->awsRetries;
    }

    public function setAwsDebug(?bool $awsDebug): ClientOptions
    {
        $this->awsDebug = $awsDebug;
        return $this;
    }

    public function getAwsDebug(): ?bool
    {
        return $this->awsDebug;
    }

    public function setLogger(?LoggerInterface $logger): ClientOptions
    {
        $this->logger = $logger;
        return $this;
    }

    public function getLogger(): ?LoggerInterface
    {
        return $this->logger;
    }

    public function setJobPollRetryDelay(?Closure $jobPollRetryDelay): ClientOptions
    {
        $this->jobPollRetryDelay = $jobPollRetryDelay;
        return $this;
    }

    public function getJobPollRetryDelay(): ?Closure
    {
        return $this->jobPollRetryDelay;
    }

    public function setRunId(?string $runId): ClientOptions
    {
        $this->runId = $runId;
        return $this;
    }

    public function getRunId(): ?string
    {
        return $this->runId;
    }

    public function setBranchId(?string $branchId): ClientOptions
    {
        $this->branchId = $branchId;
        return $this;
    }

    public function getBranchId(): ?string
    {
        return $this->branchId;
    }

    public function setBackendConfiguration(?BackendConfiguration $backendConfiguration): ClientOptions
    {
        $this->backendConfiguration = $backendConfiguration;
        return $this;
    }

    public function getBackendConfiguration(): ?BackendConfiguration
    {
        return $this->backendConfiguration;
    }

    public function setUseBranchStorage(?bool $useBranchStorage): ClientOptions
    {
        $this->useBranchStorage = $useBranchStorage;
        return $this;
    }

    public function useBranchStorage(): ?bool
    {
        return $this->useBranchStorage;
    }

    public function getRetryOnMaintenance(): ?bool
    {
        return $this->retryOnMaintenance;
    }

    public function setRetryOnMaintenance(?bool $retryOnMaintenance): void
    {
        $this->retryOnMaintenance = $retryOnMaintenance;
    }

    public function getAuthType(): ?AuthType
    {
        return $this->authType;
    }

    public function setAuthType(?AuthType $authType): ClientOptions
    {
        $this->authType = $authType;
        return $this;
    }

    /**
     * Optional project id forwarded to the Storage API client: when set, a bearer client sends
     * it as X-KBC-ProjectId on every request. Null (default) changes nothing.
     */
    public function getProjectId(): ?int
    {
        return $this->projectId;
    }

    public function setProjectId(?int $projectId): ClientOptions
    {
        if ($projectId !== null && $projectId <= 0) {
            throw new InvalidArgumentException('projectId must be a positive integer.');
        }
        $this->projectId = $projectId;
        return $this;
    }
}
