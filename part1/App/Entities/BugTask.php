<?php
declare(strict_types=1);

namespace App\Entities;

class BugTask extends Task
{
    public function calculateComplexity(): int
    {
       
        return 3;
    }

    public function getRequiredSkills(): array
    {
        return ['debugging', 'testing'];
    }
}
