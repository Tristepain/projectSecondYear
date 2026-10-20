<?php

declare(strict_types=1);

class Report
{
    private ReportGateway $gateway;

    public function __construct(ReportGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function findById(int $id): array|false
    {
        return $this->gateway->findById($id);
    }

    public function findAll(): array
    {
        return $this->gateway->findAll();
    }

    public function deleteById(int $id): bool
    {
        return $this->gateway->deleteById($id);
    }

    public function resolveReport(int $id): bool
    {
        return $this->gateway->resolve($id);
    }
}

?>
