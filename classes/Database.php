<?php
/**
 * Database – PDO Singleton
 * Provides a single shared PDO connection throughout the request.
 */

class Database
{
    private static ?PDO $instance = null;

    /**
     * Get the shared PDO connection.
     * Call Database::getInstance() anywhere after config.php is loaded.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                error_log('DB connection failed: ' . $e->getMessage());
                throw new RuntimeException(
                    'Database connection failed. ' .
                    'Please check your credentials in config.php and ensure the database exists.'
                );
            }
        }

        return self::$instance;
    }

    // Prevent external instantiation
    private function __construct() {}
    private function __clone()    {}
}
