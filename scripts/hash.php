<?php
// One-time helper: outputs a password_hash for the given plaintext
// Usage: visit http://localhost/karongi-library/scripts/hash.php
// Security: delete this file after use.
echo password_hash('admin 123', PASSWORD_DEFAULT);
