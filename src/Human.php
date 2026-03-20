<?php

namespace MythicalCreatures;

class Human {
    private string $name = 'Jane';
    private int $encounterCounter = 0;
    private bool $knockedOut = false;

    public function getName(): string {
        return $this->name;
    }

    public function encounter(): void {
        $this->encounterCounter++;
    }

    public function getEncounterCounter(): int {
        return $this->encounterCounter;
    }

    public function noticesOgre(): bool {
        return $this->encounterCounter % 3 === 0;
    }

    public function knockOut(): void {
        $this->knockedOut = true;
    }

    public function isKnockedOut(): bool {
        return $this->knockedOut;
    }

    public function wakeUp(): void {
        $this->knockedOut = false;
    }
}