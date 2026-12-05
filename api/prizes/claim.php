<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/Database.php';
$db=Database::connection();
if(($_SERVER['REQUEST_METHOD']??'')!=='POST')json_response(false,null,'Method not allowed',405);
$body=request_json();require_fields($body,['player_id']);$player=(int)$body['player_id'];
$best=$db->prepare('SELECT MIN(prize_tier) prize FROM game_sessions WHERE player_id=? AND outcome="COMPLETED" AND prize_tier IN ("MAJOR","MINOR")');$best->execute([$player]);$tier=$best->fetchColumn();if(!$tier)json_response(false,null,'Player is not qualified for a prize.',422);
$db->beginTransaction();try{$exists=$db->prepare('SELECT id FROM prize_claims WHERE player_id=? FOR UPDATE');$exists->execute([$player]);if($exists->fetch()){$db->rollBack();json_response(false,null,'Prize already claimed.',409);}$stmt=$db->prepare('INSERT INTO prize_claims (player_id,tier) VALUES (?,?)');$stmt->execute([$player,$tier]);$db->commit();json_response(true,['tier'=>$tier]);}catch(Throwable $e){$db->rollBack();json_response(false,null,'Could not record prize claim.',500);}
