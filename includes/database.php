<?php
class ContactDatabase
{
    private string $dbPath;

    public function __construct(string $dbPath)
    {
        $this->dbPath = $dbPath;
        $this->initialize();
    }

    private function initialize(): void
    {
        $directory = dirname($this->dbPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $connection = $this->getConnection();
        $connection->exec(
            'CREATE TABLE IF NOT EXISTS contact_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                company TEXT NOT NULL,
                sector TEXT NOT NULL,
                message TEXT NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            )'
        );
    }

    private function getConnection(): PDO
    {
        $pdo = new PDO('sqlite:' . $this->dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }

    public function storeMessage(array $payload): void
    {
        $connection = $this->getConnection();
        $statement = $connection->prepare(
            'INSERT INTO contact_messages (full_name, company, sector, message)
             VALUES (:full_name, :company, :sector, :message)'
        );

        $statement->execute([
            ':full_name' => $payload['full_name'],
            ':company' => $payload['company'],
            ':sector' => $payload['sector'],
            ':message' => $payload['message'],
        ]);
    }

    public function fetchMessages(): array
    {
        $connection = $this->getConnection();
        $query = $connection->query(
            'SELECT id, full_name, company, sector, message, created_at
             FROM contact_messages
             ORDER BY created_at DESC'
        );

        return $query->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
