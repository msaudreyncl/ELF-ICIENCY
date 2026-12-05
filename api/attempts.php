<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Database.php';
$db=Database::connection();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') json_response(false,null,'Method not allowed',405);
$body=request_json();require_fields($body,['player_id','attempt_number','outcome','actual_ms','contact_count']);
$player=(int)$body['player_id'];$attempt=(int)$body['attempt_number'];
if ($attempt<1||$attempt>MAX_ATTEMPTS) json_response(false,null,'Only two attempts are allowed.',422);
$check=$db->prepare('SELECT COUNT(*) FROM game_sessions WHERE player_id=?');$check->execute([$player]);if((int)$check->fetchColumn()>=MAX_ATTEMPTS)json_response(false,null,'Player attempt limit reached.',409);
$actual=min((int)$body['actual_ms'],TIME_LIMIT_MS);$contacts=max(0,(int)$body['contact_count']);$penalty=$contacts*CONTACT_PENALTY_MS;$adjusted=$actual+$penalty;$prize=$body['outcome']==='COMPLETED'?prize_tier($adjusted):'NONE';
$db->beginTransaction();try{$stmt=$db->prepare('INSERT INTO game_sessions (player_id, attempt_number, outcome, actual_ms, contact_count, penalty_ms, adjusted_ms, prize_tier) VALUES (?,?,?,?,?,?,?,?)');$stmt->execute([$player,$attempt,$body['outcome'],$actual,$contacts,$penalty,$adjusted,$prize]);$db->prepare('UPDATE players SET status=IF(?,"PENDING_INFORMATION",status) WHERE id=?')->execute([$attempt===MAX_ATTEMPTS,$player]);$db->commit();json_response(true,['id'=>(int)$db->lastInsertId(),'adjusted_ms'=>$adjusted,'prize'=>$prize]);}catch(Throwable $e){$db->rollBack();json_response(false,null,'Could not save attempt.',500);}
