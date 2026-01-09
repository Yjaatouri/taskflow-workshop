<?php
declare(strict_types=1);

namespace App\Entities;

abstract class TeamMember
{
    protected ?int $id = null;
    protected string $username;
    protected string $email;
    protected int $teamId;
    protected \DateTime $createdAt;
    protected string $passwordHash;

    public function __construct(
        string $username,
        string $email,
        string $password,
        int $teamId
    ) {
        $this->username = $username;
        $this->email = $email;
        $this->teamId = $teamId;
        $this->createdAt = new \DateTime();
        $this->setPassword($password);
    }

    
    abstract public function canCreateProject(): bool;
    abstract public function canAssignTasks(): bool;
    abstract public function getRolePermissions(): array;

    
    public function setPassword(string $password): void
    {
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
