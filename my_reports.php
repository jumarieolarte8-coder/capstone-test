<?php
// My Tickets now lives inside user.php (tab "My Tickets").
// This file only forwards old links/bookmarks there.
$query = isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : '';
header('Location: user.php' . $query . '#tickets');
exit;