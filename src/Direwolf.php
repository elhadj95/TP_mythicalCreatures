<?php

namespace MythicalCreatures;

class Direwolf {
    private string $name;
    private string $home;
    private string $size;
    private array $starks = [];

    public function __construct(string $name, string $home = 'Beyond the Wall', string $size = 'Massive') {
        $this->name = $name;
        $this->home = $home;
        $this->size = $size;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getHome(): string {
        return $this->home;
    }

    public function getSize(): string {
        return $this->size;
    }

    public function getStarksToProtect(): array {
        return $this->starks;
    }

    public function protects(Stark $stark): void {
        if (count($this->starks) >= 2) {
            return;
        }

        if ($stark->getLocation() !== $this->home) {
            return;
        }

        $this->starks[] = $stark;
        $stark->setSafe(true);
    }

    public function huntsWhiteWalkers(): bool {
        return count($this->starks) === 0;
    }

    public function leaves(Stark $stark): Stark {
        foreach ($this->starks as $key => $s) {
            if ($s === $stark) {
                unset($this->starks[$key]);
                $stark->setSafe(false);
            }
        }

        return $stark;
    }
}