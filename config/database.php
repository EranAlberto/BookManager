<?php
final class Database
{
    private string $host;
    private string $dbname;
    private string $user;
    private string $password;
    private int $port;

    public function __construct()
    {
        $file = __DIR__ . '/local.php';
        $config = is_file($file) ? require $file : require __DIR__ . '/local.example.php';
        $this->host = $config['host'];
        $this->dbname = $config['dbname'];
        $this->user = $config['user'];
        $this->password = $config['password'];
        $this->port = (int) $config['port'];
    }

    public function connect(): PDO
    {
        return new PDO("mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4", $this->user, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
