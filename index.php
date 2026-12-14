<?php
declare(strict_types=1);
require_once __DIR__ . '/../helpers.php';

$action = $_GET['action'] ?? '';
$input = input_json();

try {
    if ($action === 'register' || $action === 'login') {
        verify_csrf();
        $email = strtolower(trim((string)($input['email'] ?? '')));
        $password = (string)($input['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($password) < 8) {
            json_response(['ok' => false, 'message' => 'Enter a valid email and a password with at least 8 characters.'], 422);
        }
        if ($action === 'register') {
            $name = trim((string)($input['name'] ?? ''));
            if ($name === '' || mb_strlen($name) > 80) json_response(['ok'=>false,'message'=>'Please enter your name.'],422);
            $stmt = db()->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)');
            try { $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); }
            catch (PDOException $e) {
                if ($e->getCode() === '23000') json_response(['ok'=>false,'message'=>'An account with this email already exists.'],409);
                throw $e;
            }
            $id = (int)db()->lastInsertId();
            db()->prepare('INSERT INTO user_settings (user_id) VALUES (?)')->execute([$id]);
        } else {
            $stmt = db()->prepare('SELECT id,name,password_hash FROM users WHERE email=? LIMIT 1');
            $stmt->execute([$email]); $user = $stmt->fetch();
            if (!$user || !password_verify($password,$user['password_hash'])) json_response(['ok'=>false,'message'=>'Email or password is incorrect.'],401);
            $id = (int)$user['id']; $name = $user['name'];
        }
        session_regenerate_id(true);
        $_SESSION['user_id']=$id; $_SESSION['user_name']=$name; $_SESSION['csrf']=bin2hex(random_bytes(32));
        json_response(['ok'=>true,'redirect'=>'index.php']);
    }

    if ($action === 'logout') {
        verify_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $p['path'], '', $p['secure'], $p['httponly']);
        }
        session_destroy();
        json_response(['ok'=>true]);
    }

    $uid = require_user();
    if ($action === 'state') {
        $stmt=db()->prepare('SELECT focus_minutes,short_break_minutes,long_break_minutes,sessions_until_long,sound_enabled,notifications_enabled FROM user_settings WHERE user_id=?');
        $stmt->execute([$uid]); $settings=$stmt->fetch() ?: [];
        $today=db()->prepare("SELECT COUNT(*) sessions, COALESCE(SUM(completed_seconds),0) seconds FROM focus_sessions WHERE user_id=? AND session_type='focus' AND completed=1 AND DATE(started_at)=CURDATE()");
        $today->execute([$uid]); $todayStats=$today->fetch();
        $totals=db()->prepare("SELECT COUNT(*) sessions, COALESCE(SUM(completed_seconds),0) seconds FROM focus_sessions WHERE user_id=? AND session_type='focus' AND completed=1");
        $totals->execute([$uid]); $totalStats=$totals->fetch();
        $checks=db()->prepare('SELECT COUNT(*) FROM wellness_logs WHERE user_id=?'); $checks->execute([$uid]);
        $weekly=db()->prepare("SELECT DATE(started_at) day, FLOOR(SUM(completed_seconds)/60) minutes FROM focus_sessions WHERE user_id=? AND session_type='focus' AND completed=1 AND started_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(started_at)");
        $weekly->execute([$uid]);
        $history=db()->prepare('SELECT session_type,completed_seconds,completed,started_at FROM focus_sessions WHERE user_id=? ORDER BY id DESC LIMIT 12');
        $history->execute([$uid]);
        json_response(['ok'=>true,'settings'=>$settings,'today'=>$todayStats,'totals'=>$totalStats,'checkins'=>(int)$checks->fetchColumn(),'weekly'=>$weekly->fetchAll(),'history'=>$history->fetchAll()]);
    }
    if ($action === 'settings') {
        verify_csrf();
        $f=(int)($input['focus_minutes']??25); $s=(int)($input['short_break_minutes']??5);
        $l=(int)($input['long_break_minutes']??15); $n=(int)($input['sessions_until_long']??4);
        if ($f<1||$f>180||$s<1||$s>60||$l<1||$l>90||$n<2||$n>8) json_response(['ok'=>false,'message'=>'One or more timer values are outside the allowed range.'],422);
        $stmt=db()->prepare('UPDATE user_settings SET focus_minutes=?,short_break_minutes=?,long_break_minutes=?,sessions_until_long=?,sound_enabled=?,notifications_enabled=? WHERE user_id=?');
        $stmt->execute([$f,$s,$l,$n,!empty($input['sound_enabled'])?1:0,!empty($input['notifications_enabled'])?1:0,$uid]);
        json_response(['ok'=>true,'message'=>'Your preferences have been saved.']);
    }
    if ($action === 'session') {
        verify_csrf();
        $type=(string)($input['session_type']??'focus');
        if (!in_array($type,['focus','short_break','long_break'],true)) json_response(['ok'=>false,'message'=>'Invalid session type.'],422);
        $planned=max(1,min(10800,(int)($input['planned_seconds']??0)));
        $completed=max(0,min($planned,(int)($input['completed_seconds']??0)));
        $isComplete=!empty($input['completed']) && $completed >= $planned;
        $start=strtotime((string)($input['started_at']??''));
        if (!$start || $start > time()+60 || $start < time()-86400) $start=time()-$completed;
        $end=time();
        db()->prepare('INSERT INTO focus_sessions (user_id,session_type,planned_seconds,completed_seconds,completed,started_at,ended_at) VALUES (?,?,?,?,?,?,?)')
          ->execute([$uid,$type,$planned,$completed,$isComplete?1:0,date('Y-m-d H:i:s',$start),date('Y-m-d H:i:s',$end)]);
        json_response(['ok'=>true]);
    }
    if ($action === 'checkin') {
        verify_csrf();
        $activity=(string)($input['activity']??'');
        if (!in_array($activity,['water','stretch','eye_rest'],true)) json_response(['ok'=>false,'message'=>'Invalid reminder type.'],422);
        db()->prepare('INSERT INTO wellness_logs (user_id,activity,logged_at) VALUES (?,?,NOW())')->execute([$uid,$activity]);
        json_response(['ok'=>true,'message'=>'Nice work. Your check-in has been saved.']);
    }
    json_response(['ok'=>false,'message'=>'Unknown action.'],404);
} catch (Throwable $e) {
    error_log((string)$e);
    json_response(['ok'=>false,'message'=>'Something went wrong. Check your database setup and try again.'],500);
}
