<?php
declare(strict_types=1);

/**
 * Small JSON-file storage layer for a classroom demonstration.
 * This is NOT suitable for real confidential shelter records.
 */
class JsonStore
{
    private string $directory;

    public function __construct(string $directory)
    {
        $this->directory = $directory;
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
        $this->initialize('residents', []);
        $this->initialize('staff', []);
        $this->initialize('services', []);
        $this->initialize('inventory', []);
        $this->initialize('users', []);
    }

    private function path(string $name): string
    {
        $allowed = ['residents', 'staff', 'services', 'inventory', 'users'];
        if (!in_array($name, $allowed, true)) {
            throw new InvalidArgumentException('Unknown data file.');
        }
        if ($name === 'users') {
            return $this->directory . '/user.json';
        }
        return $this->directory . '/' . $name . '.json';
    }

    private function initialize(string $name, array $default): void
    {
        $path = $this->path($name);
        if (!file_exists($path)) {
            file_put_contents($path, json_encode($default, JSON_PRETTY_PRINT), LOCK_EX);
        }
    }

    public function all(string $name): array
    {
        $contents = file_get_contents($this->path($name));
        $decoded = json_decode($contents ?: '[]', true);
        return is_array($decoded) ? $decoded : [];
    }

    public function saveAll(string $name, array $records): void
    {
        $json = json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if ($json === false || file_put_contents($this->path($name), $json, LOCK_EX) === false) {
            throw new RuntimeException('Could not save data. Check folder permissions.');
        }
    }

    public function add(string $name, array $record): void
    {
        $records = $this->all($name);
        $records[] = $record;
        $this->saveAll($name, $records);
    }

    public function update(string $name, string $id, array $changes): bool
    {
        $records = $this->all($name);
        foreach ($records as $index => $record) {
            if (($record['id'] ?? '') === $id) {
                $records[$index] = array_merge($record, $changes);
                $this->saveAll($name, $records);
                return true;
            }
        }
        return false;
    }

    public function delete(string $name, string $id): bool
    {
        $records = $this->all($name);
        $filtered = array_values(array_filter(
            $records,
            fn(array $record): bool => ($record['id'] ?? '') !== $id
        ));
        if (count($filtered) === count($records)) {
            return false;
        }
        $this->saveAll($name, $filtered);
        return true;
    }

    public function find(string $name, string $id): ?array
    {
        foreach ($this->all($name) as $record) {
            if (($record['id'] ?? '') === $id) {
                return $record;
            }
        }
        return null;
    }
}
