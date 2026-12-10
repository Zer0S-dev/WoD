<?php
/**
 * Legacy endpoint kept temporarily for old bookmarks/forms.
 * Database credentials are no longer collected from players and this endpoint
 * must never create a database or write a PHP configuration file.
 */

header('Location: ../../../install.php', true, 303);
exit;
