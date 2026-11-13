<?php

declare(strict_types=1);

namespace models\dal\objects\event;

final class Tournament extends Event
{
    private int $id;
    private string $name;
    private string $format;
    private string $status;

    public function __construct(array $params)
    {
        $this->id = (int) ($params['tournament_id'] ?? $params['id'] ?? 0);
        $this->name = $params['name'] ?? '';
        $this->format = $params['format'] ?? 'direct_elimination';
        $this->status = $params['status'] ?? 'registration';
        
        if (isset($params['start_date'])) {
            $this->setStartDate(new \DateTimeImmutable($params['start_date']));
        }
        if (isset($params['duration'])) {
            $this->setDuration((int) $params['duration']);
        }
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getFormat(): string { return $this->format; }
    public function getStatus(): string { return $this->status; }
}
?>