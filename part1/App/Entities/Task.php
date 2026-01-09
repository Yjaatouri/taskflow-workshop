<?php
declare(strict_types=1);

namespace App\Entities;

use App\Interfaces\Assignable;
use App\Interfaces\Prioritizable;
use App\Interfaces\Commentable;

abstract class Task implements Assignable, Prioritizable, Commentable
{
    protected ?int $id = null;
    protected string $title;
    protected string $description;
    protected int $projectId;
    protected ?int $assigneeId = null;
    protected int $reporterId;
    protected string $priority = 'medium';
    protected string $status = 'todo';
    protected float $estimatedHours = 0.0;
    protected float $actualHours = 0.0;
    protected ?\DateTime $dueDate = null;
    protected \DateTime $createdAt;
    protected \DateTime $updatedAt;

    public function __construct(
        string $title,
        string $description,
        int $projectId,
        int $reporterId
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->projectId = $projectId;
        $this->reporterId = $reporterId;
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
    }


    abstract public function calculateComplexity(): int;
    abstract public function getRequiredSkills(): array;
}
