<?php
declare(strict_types=1);

namespace App\Entities;

class MaintenanceTask extends Task
{
    public function calculateComplexity(): int
    {
        
        return 2;
    }

    public function getRequiredSkills(): array
    {
        return ['maintenance', 'monitoring'];
    }
}
