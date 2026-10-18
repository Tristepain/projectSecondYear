
<?php

declare(strict_types=1);

class Schedule
{
    private ScheduleGateway $gateway;

    public function __construct(ScheduleGateway $gateway)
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

    public function deleteById(): bool
    {
        return $this->gateway->deleteByID($id);
    }
}

?>
