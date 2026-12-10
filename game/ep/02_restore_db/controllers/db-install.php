<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = $_POST['db_host'];
    $db_name = $_POST['db_name'];
    $db_user = $_POST['db_user'];
    $db_password = $_POST['db_password'];

    // Check if database host is empty
    if (empty($db_host)) {
        header("Location: index.php?status=error&message=" . urlencode("Database host is empty. Please provide a valid host."));
        exit();
    }

    try {
        // Connect to the database
        $conn = @new mysqli($db_host, $db_user, $db_password);

        // Check connection error
        if ($conn->connect_error) {
            if (strpos($conn->connect_error, 'php_network_getaddresses') !== false) {
                throw new Exception("Unable to resolve the host. Please ensure that the host '$db_host' is correct.");
            } else {
                throw new Exception("Connection failed: " . $conn->connect_error);
            }
        }

        // Create the database if it doesn't exist
        $sql = "CREATE DATABASE IF NOT EXISTS $db_name";
        if ($conn->query($sql) === TRUE) {
            // Create table after database is created
            $conn->select_db($db_name);
            $create_table_sql = "
                CREATE TABLE IF NOT EXISTS users (
                    id INT(11) AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(255) NOT NULL,
                    life INT(11) NOT NULL DEFAULT 1,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ";
            if ($conn->query($create_table_sql) === TRUE) {
                // Create the config.php file
                $config_content = "<?php\n";
                $config_content .= "define('DB_HOST', '{$db_host}');\n";
                $config_content .= "define('DB_NAME', '{$db_name}');\n";
                $config_content .= "define('DB_USER', '{$db_user}');\n";
                $config_content .= "define('DB_PASSWORD', '{$db_password}');\n\n";
                $config_content .= "function get_db_connection() {\n";
                $config_content .= "    \$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);\n";
                $config_content .= "    if (\$conn->connect_error) {\n";
                $config_content .= "        die('Connection failed: ' . \$conn->connect_error);\n";
                $config_content .= "    }\n";
                $config_content .= "    return \$conn;\n";
                $config_content .= "}\n";
                $config_content .= "?>";

                // Save the config file
                file_put_contents('../../../config.php', $config_content);
                //file_put_contents('../../../phil.js');

                // Success redirect with message
                header("Location: ../index.php?status=success&message=" . urlencode("Database created successfully ! Ready to register new user."));
                exit();
            } else {
                throw new Exception("Error creating table: " . $conn->error);
            }
        } else {
            throw new Exception("Error creating database: " . $conn->error);
        }

        $conn->close();
    } catch (Exception $e) {
        // Error handling
        header("Location: ../index.php?status=error&message=" . urlencode($e->getMessage()));
        exit();
    }
}
?>
