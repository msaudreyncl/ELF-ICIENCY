<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/Database.php';
$db=Database::connection();
$sql='SELECT p.id,p.player_number,p.display_name,COUNT(s.id) attempts,MIN(CASE WHEN s.outcome="COMPLETED" THEN s.adjusted_ms END) best_ms,MIN(CASE WHEN s.outcome="COMPLETED" THEN s.prize_tier END) prize,EXISTS(SELECT 1 FROM prize_claims c WHERE c.player_id=p.id) claimed FROM players p LEFT JOIN game_sessions s ON s.player_id=p.id GROUP BY p.id,p.player_number,p.display_name ORDER BY p.created_at DESC';
json_response(true,$db->query($sql)->fetchAll());
