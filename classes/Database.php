<?php

class Database
{
    /** The one and only instance of this class */
    private static ?Database $instance = null;

    /** The actual PDO connection */
    private PDO $connection;

    /**
     * Private constructor — only this class can call  new Database().
     * PDO is PHP's modern, secure database abstraction layer.
     */
    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw on error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows as key=>value arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepared statements
        ];

        $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    /**
     * Returns the shared instance. Creates it on the very first call.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /** Returns the raw PDO object (used by BaseModel) */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
