<?php
declare(strict_types=1);

namespace App\Entities;

class FeatureTask extends Task
{
    public function calculateComplexity(): int
    {
        
        return 5;
    }

    public function getRequiredSkills(): array
    {
        return ['backend', 'frontend', 'design'];
    }
}
