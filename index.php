<?php

// CONFIGURATION DATA:
//		WALLETS:
$ltc = 'LcYWWWjN2KQbmPYoEWfuXtfdoo7nrAbCw4';
//		TOKENS:
$DPBT = '7758522453:AAHwyJ0fksdTWVyDQRZd_8IeVSeW_2A7pt0';
$T4000 = '8668001483:AAFwLb5ew3GPd2oSGNurXnP86B1w5s1Vr68';
$T4002 = '8624192578:AAHmP9EHKkNY4CiJsVWYnwO68DB0SBkLIwg';
$T7000 = '8425765901:AAEC9oQOeO7D6C1hkgh3fOXY0Xdc3UqEMBw';
$T7001 = '8733619696:AAG71f3KGiSOKVM609qv4emC-NZ08iw-HPY';
//		USERNAMES:
$DZUN = 'DIZ_PATCHER_BOT';
$M1UN = 'NEW_4000_BOT';
$M2UN = 'NEW_4002_BOT';
$OTUN = 'NEW_7000_BOT';
$OBUN = 'MY_7001_BOT';
//		DOCUMENTS:
$UA_URL = 'https://telegra.ph/POLZOVATELSKOE-SOGLASHENIE-I-PRAVILA-ISPOLZOVANIYA-05-20';
$PP_URL = 'https://telegra.ph/PRIVACY-POLICY-05-17-98';

// FIREWALL | SECURITY RULES:
//		CALLBACK ADOPT:
if (!empty($callback)) {
	$cID = $ci;
	$mID = $cmID;
}
//		BLOCK NO-ID NO-STATUS REQUESTS:
if (empty($status) OR $status == '') {
	exit;
}
//		MUTE FOR MOLDCELL NUMBER:
if ($T == $T4002 AND $m !== 'START') {
	exit;
}
//		DOCUMENTS MUST BE KNOWN:
if ($user['agreement'] == '0' AND $m !== 'START' AND !is_numeric($m)) {
	$m = 'AGREEMENT';
}

// FRONTEND PREPARING:
//		TIME QUOTAS:
$u1m = '2592000';
$u6m = '15768000';
//		DATA EXTRACTIONS:
$null = '';
$TME = $ssl.$TgSH.'/';
$stut = PHP_EOL.'    RATIO: '.$ratio;
list($DPID, $DPKEY) = explode(':', $DPBT);
//		DEEP-LINKING:
$DL = '?start=';
$refURL = $TME.$DZUN.$DL.$uID;
//		ABONS FOR PAYMENT:
switch($m){
	case 'VIP':$ivc = '50'; break;
	case 'PRM':$ivc = '3'; break;
	case 'PRO':$ivc = '25'; break;
	case 'MIN':$ivc = '6'; break;
}

//	FUNCTIONS:
function sDsg($DPT, $C, $X, $K) {
	file_get_contents('https://api.telegram.org/bot'.$DPT.'/sendMessage?chat_id='.$C.'&text='.urlencode($X).'&reply_markup='.$K.'&parse_mode=html&disable_web_page_preview=true');
}
function rDsg($DPT, $cID, $mID, $t, $kb) {
	file_get_contents('https://api.telegram.org/bot'.$DPT.'/sendMessage?chat_id='.$cID.'&text='.urlencode($t).'&reply_to_message_id<='.$mID.'&reply_markup='.$kb.'&parse_mode=html&disable_web_page_preview=true');
}
function dDsg($DPT, $C, $mID) {
	file_get_contents('https://api.telegram.org/bot'.$DPT.'/deleteMessage?chat_id='.$C.'&message_id='.$mID);
}
function cAC($cID, $mID) {
	sleep(10);
	dMsg($cID, $mID);
	dMsg($cID, $mID+1);
}
function pinCM($cID, $mID) {
	file_get_contents($GLOBALS['api'].'/pinChatMessage?chat_id='.$cID.'&message_id='.$mID.'&disable_notification=false');
}

// CUSTOM MENUES & KEYBOARDS:
//		INLINE BUTTONS:
$MD = array ("text" => 'MD+🇲🇩', "callback_data" => 'MD');
$RU = array ("text" => 'RU+🇷🇺', "callback_data" => 'RU');
$DEL = array ("text" => 'скрыть'.PHP_EOL.'из'.PHP_EOL.'истории', "callback_data" => 'DEL');
$DIZ = array ("text" => "★ пожертвовать ★", "url" => $TME.$DZUN.$DL.'donate');
$UPGRADE = array ("text" => '★+оформить+подписку+★', "callback_data" => "UPG", "style" => "danger");
$BACK = array ("text" => '«+НАЗАД', "callback_data" => "DEL", "style" => "danger");
$PROMO = array ("text" => 'PROMO:'.PHP_EOL.'I+месяц+=+$3', "callback_data" => "PRM");
$MINI = array ("text" => 'MINI:'.PHP_EOL.'1+месяц+=+$6', "callback_data" => "MIN");
$PRO = array ("text" => 'PRO:'.PHP_EOL.'6+месяцев+=+$25', "callback_data" => "PRO");
$VIP = array ("text" => 'VIP:'.PHP_EOL.'$50+навсегда', "callback_data" => "VIP");
$BUSINESS = array ("text" => 'BUSINESS:'.PHP_EOL.'1+билет+=+$0.2', "callback_data" => "BIZ");
$BALANCE = array ("text" => 'пополнить'.PHP_EOL.'баланс', "callback_data" => "BLC");
$ERROR = array ("text" => 'ОТЧЕТ'.PHP_EOL.'об'.PHP_EOL.'ошибке', "callback_data" => 'ERR');
$HELP = array ("text" => 'получить'.PHP_EOL.'СПРАВКУ', "callback_data" => 'H');
$PATCH = array ("text" => '✓'.PHP_EOL.'установить'.PHP_EOL.'патч', "url" => $TME.'setlanguage/biletemd', "style" => "success");
$ORANGE = array ("text" => "ORANGE", "callback_data" => "ORG", "style" => "danger");
$MOLDCELL = array ("text" => "MOLDCELL", "url" => $TME.$M2UN.$DL.'DP', "style" => "primary");
$TBUS = array ("text" => '🚎+ТРОЛЛЕЙБУС', "url" => $TME.$OTUN.$DL.'8888', "style" => "danger");
$BUS = array ("text" => '🚌+АВТОБУС', "url" => $TME.$OBUN.$DL.'8888', "style" => "danger");
$B4000 = array ("text" => '4000'.PHP_EOL.'🚎+и+🚌', "url" => $TME.$M2UN.$DL.'DP', "style" => "primary");
$B7000 = array ("text" => '7000'.PHP_EOL.'🚎', "url" => $TME.$OTUN.$DL.'8888', "style" => "danger");
$B7001 = array ("text" => '7001'.PHP_EOL.'🚌', "url" => $TME.$OBUN.$DL.'8888', "style" => "danger");
$GEN = array ("text" => 'сгенерироывать'.PHP_EOL.'ПРОБНЫЙ'.PHP_EOL.'БИЛЕТ', "url" => $TME.$M1UN.$DL.'8888');
$DPB = array ("text" => 'запустить'.PHP_EOL.'ДИСПЕТЧЕРА', "url" => $TME.$DZUN.$DL.$title);
$MD0M = array ("text" => 'MOLDCELL'.PHP_EOL.'4O00', "url" => $TME.$M1UN.$DL.$m, "style" => "primary");
$OR0M = array ("text" => 'ORANGE'.PHP_EOL.'7O00', "url" => $TME.$OTUN.$DL.$m, "style" => "danger");
$OR1M = array ("text" => 'ORANGE'.PHP_EOL.'7O01', "url" => $TME.$OBUN.$DL.$m, "style" => "danger");
$AGREEMENT = array ("text" => 'ПОЛЬЗОВАТЕЛЬСКОЕ'.PHP_EOL.'СОГЛАШЕНИЕ', "url" => $UA_URL);
$POLICY = array ("text" => 'ПОЛИТИКА'.PHP_EOL.'КОНФИДЕНЦИАЛЬНОСТИ', "url" => $PP_URL);
$WTHEME = array ("text" => 'светлая+тема', "url" => $TME.'addtheme/imessage8iz');
$BTHEME = array ("text" => 'темная+тема', "url" => $TME.'addtheme/blackp1xel');
$GTHEME = array ("text" => 'золотая+тема', "url" => $TME.'addtheme/dd_gold_8iz');
$AGRC1 = array ("text" => '✅'.PHP_EOL.'ознакомлен', "callback_data" => 'RID', "style" => "success");
$AGRC0 = array ("text" => '☑️'.PHP_EOL.'ознакомлен', "callback_data" => "RID", "style" => "danger");
$AGRD0 = array ("text" => '+', "callback_data" => 'UA');
$AGRD1 = array ("text" => 'согласен'.PHP_EOL.'👍', "callback_data" => 'AGR', "style" => "primary");
$COPY = array ("text" => 'клик', "copy_text" => 'текст+для+копирования');
$PAY = array ("text" => 'отплатить+$'.$ivc, "callback_data" => $ivc, "style" => "success");
//		INLINE KEYBOARDS:
$PAYKB = json_encode(array("inline_keyboard" => [[$PAY,$BACK]]));
$DPSK = json_encode(array("inline_keyboard" => [[$DPB]]));
//		BOTTOM KEYBOARDS:
$NA[] = array();
$menu = json_encode(array('resize_keyboard' => true, 'one_time_keyboard' => false, 'keyboard' => $NA));

//	TEXT SAMPLES:
//		STRINGS:
$CACT = $null;
$NEWT = '➽ ВНИМАНИЕ! НОВОЕ СОБЫТИЕ:';
$HELLO = 'Приветствую тебя, пассажир!';
$ADAT = '<pre><code class="language-✄ ✄ ✄">данное сообщение будет автоматически удалено через 10 секунд</code></pre>';
$H1 = '<blockquote expandable>КАК БЫСТРО ИЗВЛЕЧЬ КООРДИНАТЫ С ФОТОГРАФИИ'.PHP_EOL.'Просто отправь мне фотку с координатами, а я...'.PHP_EOL.'• сперва извлеку весь текст, который мне удастся распознать на фото'.PHP_EOL.'• если в этом тексте будут содержаться координаты - выпишу их отдельно, чтоб тебе было проще их скопировать и вставить, при необходимости, в свою карту'.PHP_EOL.'• и наконец, предоставлю геопозицию по этим координатам, чтобы ты мог легко прийти на место, даже не сворачивая мессенджер, либо открыть точку на своей любимой карте в 1 клик (зависит от того какая карта у тебя настроена дефолтной в твоем T-клиенте).</blockquote>';
$H2 = '<blockquote expandable>КАК ГЕНЕРИРОВАТЬ БОЛЕЕ 1 БИЛЕТА В ЧАС'.PHP_EOL.'Для этого необходимо прокачать статус своего аккаунта: /upgrade'.PHP_EOL.'Текущий статус подскажет команда: /status'.PHP_EOL.'Полную информацию об аккаунте и доступные настройки можно запросить командой: /settings</blockquote>';
$H3 = '<blockquote expandable>ЕСЛИ ГЕНЕРАТОР ПЕРЕСТАЛ ОТВЕЧАТЬ ИЛИ ВЫДАЕТ ВЕЧНУЮ ОШИБКУ'.PHP_EOL.'Попробуйте почистить кэш своего аккаунта, сбросить сохраненные временные данные вашей учетной записи - /break'.PHP_EOL.'Если это не помогло, попробуйте полностью удалитб учетную запись и зарегистрироваться снова. </blockquote>';
$H4 = '<blockquote expandable>КАК ПОЛНОСТЬЮ УДАЛИТЬ АККАУНТ С СЕРВИСА'.PHP_EOL.'Команда /exit полностью стирает с сервиса все ваши данные.'.PHP_EOL.'ВНИМАНИЕ! Используйте команду с осторожностью. При ее применении удаляются безвозвратно все ваши данные, включая подписку и баланс. Восстановить эти данные будет НЕВОЗМОЖНО!</blockquote>';
//		CONSTRUCTIONS:
$TODPTXT = '<pre><code class="language-'.$HELLO.'"><i>Перед использованием необходимо:</i></code></pre>';
$DOCTXT = 'Чтобы продолжить, пожалуйста, ознакомьтесь с <a href="'.$UA_URL.'">Пользовательским Соглашением</a> и <a href="'.$PP_URL.'">Политикой Конфиденциальности</a> и подтвердите, что принимаете предложенные условия и согласны их соблюдать:';

//	DEPENDENCIES:
//		AUTO CLEANER ALERT:
if ($T !== $DPBT) {
	$CACT = $ADAT;
}
//		RATIO:
if(str_starts_with($message,'/')){
	$ratio = $ratio-2;
	mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
}
//		STATUS DEPENDENCIES:
switch ($status) {
	case '0':
		$stat = 'BANNED';
		exit;
		break;
	case '1':
		$stat = 'GUEST';
		break;
	case '2':
		$stat = 'VIP';
		break;
	case '9':
		$stat = 'PRO';
		break;
	case '3':
		$stat = 'MINI';
		break;
	case '$':
		$stat = 'BUSINESS';
		if ($balance < 7) {
			$status = '1';
			mysqli_query($q, "UPDATE users SET status = '$status' WHERE id = '$uID'");
			$stat = 'GUEST';
			mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$uID'");
		} else {
			$stut = PHP_EOL.'    Баланс : <b>'.$balance.'</b> MDL';
		}
		break;
	case 'F':
		if (is_numeric($temp) AND strlen($temp) == 1 AND $temp !== 0) {
			$stat = 'FREE»FORCE';
			$stut = ' <b>'.$temp.'</b>'.$stut;
		} else {
			$status = '1';
			mysqli_query($q, "UPDATE users SET status = '$status' WHERE id = '$uID'");
			$stat = 'GUEST';
			if ($temp == '0') {
				mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$uID'");
			}
		}
		break;
	case '8':
		$stat = 'PROMO';
		if ($uTime > $balance) {
			$status = '1';
			mysqli_query($q, "UPDATE users SET status = '$status' WHERE id = '$uID'");
			$stat = 'GUEST';
			mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$uID'");
		} else
		{
			$limit = date('m/d/Y H:i:s', $balance);
			$stut = PHP_EOL.'    Истекает: '.$limit.$stut;
		}
		break;
	case '★':
		$stat = '«<code>'.$status.'</code>»';
		$stut = PHP_EOL.'    Ранг: MASTER'.PHP_EOL.'    Баланс счета: '.$balance.' MDL'.$stut;
		break;
	default:
		$stat = '<b>'.$status.'</b> #UNKNOWN';
		break;
}
//		PASSANGER BASIC DATA COLLECT:
if (!empty($username)) {
	$psg = '    <a href="'.$TME.$username.'">'.$fn.' '.$ln.'</a>'.PHP_EOL.'    ID: <code>'.$uID.'</code>'.PHP_EOL.'    UIN: @'.$username.PHP_EOL.'    Статус: <b>'.$stat.'</b>'.$stut;
} else
{
	$psg = '    <a href="tg://openmessage?user_id='.$uID.'">'.$fn.' '.$ln.'</a>'.PHP_EOL.'    ID: <code>'.$uID.'</code>'.PHP_EOL.'    Статус: <b>'.$stat.'</b>'.$stut;
}
//		CAPTCHA:
if (str_starts_with ($user['temp'], 'CAPTCHA=')) {
	if ($message !== substr($user['temp'], 8)) {
		$num = '0123456789';
		$str = substr(str_shuffle($num), 0, 5);
		$temp = 'CAPTCHA='.$str;
		mysqli_query($q, "UPDATE users SET temp = '$temp' WHERE id = '$C'");
		$captcha = $app.'TXT2IMG/captcha.php?text='.$str;
		sndP($C, $captcha, '<pre><code class="language-✗ Неудача!">Пожалуйста, попробуйте еще раз..</code></pre>', $menu);
		dMsg($cID, $mID-1);
		dMsg($cID, $mID);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
	} else
	{
		rMsg($cID, $mID, '<pre><code class="language-✓ Успешно!">Каптча пройдена, вы не бот!</code></pre>', $menu);
		mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$cID'");
		sleep(5);
		dMsg($cID, $mID-1);
		$mID = $mID+1;
		dMsg($cID, $mID-1);
		$m = 'AGREEMENT';
	}
}
//		PHOTOS ANALYSING:
if (!empty($photo) AND $ocr !== '') {
	$pattern_3 = '/\b\d{3}\b/';
	$pattern_4 = '/\b\d{4}\b/';
	if (preg_match($pattern_3, $ocr, $matches)) {
		$m = $matches[0];
	} elseif (preg_match($pattern_4, $ocr, $matches)) {
		$m = $matches[0];
		if (str_starts_with($m, '7') OR str_starts_with($m, '4')) {
			$m = $matches[1];
		}
			$ratio = $ratio+3;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	} else {
		fMsg($master, $cID, $mID);
			$ratio = $ratio+3;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
	}
}

//		LAUNCHERS:
if ($m == 'START') {
	$hash = substr(md5(time()), 0, 20);
	//		FOR DISPATCHER:
	if ($T == $DPBT) {
		if (str_starts_with($d, 'REF')) {
			list($ref, $refID) = explode ('F', $d);
			$d = 'REF';
		}
		$DBses = mysqli_query ($q, "SELECT * FROM sessions WHERE user = '$C' AND bot = '$botID'");
		//		NEW PASSENGER:
		if (mysqli_num_rows ($DBses) == 0) {
			mysqli_query ($q, "INSERT INTO sessions (hash, user, bot, time) VALUES ('$hash', '$C', '$botID', '$uTime')");
			sDsg($DPBT, $master, '<pre><code class="language-'.$NEWT.'">☞  пользователь авторизован ☜</code></pre><blockquote expandable><i>Пассажир</i>'.PHP_EOL.$psg.PHP_EOL.'<i>успешно прошел</i> #АВТОРИЗАЦИЮ</blockquote>', $menu);
				$ratio = $ratio+100;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			//		CAPTCHA START:
			$str = substr(str_shuffle('0123456789'), 0, 5);
			$temp = 'CAPTCHA='.$str;
			mysqli_query($q, "UPDATE users SET temp = '$temp' WHERE id = '$uID'");
			$captcha = $app.'TXT2IMG/captcha.php?text='.$str;
			sndP($C, $captcha, '<pre><code class="language-'.$HELLO.'">Чтобы продолжить, пожалуйста, введи <i>цифры</i> с картинки:</code></pre>', $menu);
			exit;
		}
		//		FOR CAPTCHA PASSED:
		else
		{
			if (empty($d)) {
				$DBfrom = mysqli_query ($q, "SELECT * FROM sessions WHERE user = '$uID' ORDER BY time LIMIT 1");
				$from = mysqli_fetch_assoc($DBfrom);
				$fromb = $from['bot'];
				$DBfb = mysqli_query ($q, "SELECT * FROM bots WHERE id = '$fromb'");
				$fbdb = mysqli_fetch_assoc($DBfb);
				$d = $fbdb['title'];
			}

		}
	}
	//		FOR NO-DP SERVICE:
	else
	{
		$DBses = mysqli_query ($q, "SELECT * FROM sessions WHERE user = '$uID'");
		//		NEW PASSENGER:
		if (mysqli_num_rows ($DBses) == 0) {
			sMsg($cID, $TODPTXT, $DPSK);
			mysqli_query ($q, "INSERT INTO sessions (hash, user, bot, time) VALUES ('$hash', '$uID', '$botID', '$uTime')");
			dMsg($cID, $mID);
			$ratio = $ratio+10;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			exit;
		}
		//		LOGGED PASSENGER:
		elseif (mysqli_num_rows ($DBses) == 1) {
			if (empty($d)) {
				$ses = mysqli_fetch_assoc($DBses);
				$sesb = $ses['bot'];
				//		LOGGED IN DP:
				if ($sesb == $DPID) {
					$d = 'DP';
				}
				//		PASS TO DP:
				else
				{
					sMsg($cID, $TODPTXT, $DPSK);
					mysqli_query ($q, "UPDATE sessions SET bot = '$botID' WHERE id = '$uID'");
					dMsg ($cID, $mID);
					$ratio = $ratio-1;
					mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
					exit;
				}
			}
		} else
		{
			if (empty($d)) {
				$DBfrom = mysqli_query ($q, "SELECT * FROM sessions WHERE user = '$uID' ORDER BY time LIMIT 1");
				$from = mysqli_fetch_assoc($DBfrom);
				$fromb = $from['bot'];
				if ($botID == $fromb) {
					$d = 'DP';
				} else {
					$DBfb = mysqli_query ($q, "SELECT * FROM bots WHERE id = '$fromb'");
					$fbdb = mysqli_fetch_assoc($DBfb);
					$d = $fbdb['title'];
				}
			}
		}
		//		MOLDCELL REQUESTS:
		if ($T == $T4002) {
			if ($d == '4000' OR $d == 'DP') {
				$MM = json_encode(array("inline_keyboard" => [[$GEN]]));
				sMsg($cID, 'Отлично! Теперь можешь попробовать сгенерировать свой первый билет!', $MM);
				dMsg($cID, $mID);
				$mID = $mID+1;
				mysqli_query ($q, "UPDATE users SET temp = '$mID' WHERE id = '$uID'");
				$ratio = $ratio+1;
				mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
			else
			{
				sMsg($cID, $TODPTXT, $DPSK);
				dMsg($cID, $mID);
				$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
			exit;
		}
		//		MOLDCELL GEN:
		if ($T == $T4000) {
			if ($d == '4002' OR $d == '8888') {
				$m == '8888';
			} else
			{
				sMsg($cID, $TODPTXT, $DPSK);
				dMsg($cID, $mID);
				$ratio = $ratio-1;
				mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
		}
	}
	//		SUMS FOR PAY:
	if (is_numeric($d) AND strlen($d) == 1 OR strlen($d) == 2) {
		$m = 'IVC';
	} 
	//		DEEP LINKING:
	else
	{
		$m = $d;
		if (!empty($p)) {
			$d = $p;
		}
	}
}
//		SUMS FOR PAY CATCHING:
if (is_numeric($m) AND strlen($m) == 1 OR strlen($m) == 2) {
	$d = $m;
	$m = 'IVC';
}

//	LIST OF COMMANDS & REACTIONS:
switch ($m) {
	//		START FROM START:
	case 'S':
	case 'START':
	case 'UPDATE':
	case 'RESTART':
		exit;
		break;

	//		REFERALS:
	case 'REF':
		exit;
		break;

	//		CLEAN OR BACK BUTTON:
	case 'ERR':
	case 'DEL':
		dMsg($cID, $mID);
		exit;
		break;

	//		PAYMENTS:
	case 'IVC':
	  	sMsg($cID,'Для успешного зачисления средств и начисления вашему аккаунту соответствующих привелегий, пожалуйста, переведите $<code>'.$d.'</code> на Litecoin адрес:'.PHP_EOL.'<code>'.$ltc.'</code>'.PHP_EOL.'в течение следующих 30 минут',$menu);
	  		$ratio = $ratio-5;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  	exit;
	  	break;
	  	
	//		ACCOUNT UPGRADE:
	case 'UPG':
	case 'UPGRADE':
	case 'ABONEMENT':
	case 'SUBSCRIBE':
		if ($status == '1') {
			$MM = json_encode(array("inline_keyboard" => [[$PROMO], [$PRO], [$VIP], [$BUSINESS]]));
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		} elseif ($status == '8' OR $status == 'F') {
			$MM = json_encode(array("inline_keyboard" => [[$MINI], [$PRO], [$VIP], [$BUSINESS]]));
		} elseif ($status == '$') {
			$MM = json_encode(array("inline_keyboard" => [[$PRO], [$VIP], [$BALANCE]]));
			$ratio = $ratio+1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		} else
		{
			$MM = json_encode(array("inline_keyboard" => [[$BALANCE]]));
			$ratio = $ratio+2;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		}
		sMsg($cID, 'На данный момент вам доступны следующие виды подписки:', $MM);
		exit;
		break;

	//		PROMO STATUS:
	case 'PRM':
	case 'PROMO':
	  	sMsg($cID,'<pre><code class = "language-абонемент «PROMO»"><i>Период действия:</i> <b>только I (первый) месяц</b>'.PHP_EOL.'<i>Стоимость абонемента:</i> <b>$3</b> </code></pre>',$PAYKB);
	  		$ratio = $ratio+1;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  	exit;
	  	break;
	  	
	//		MINIMAL STATUS:
	case 'MIN':
	case 'MINI':
	  	sMsg($cID,'<pre><code class = "language-абонемент «MINI»"><i>Период действия:</i> <b>1 месяц</b>'.PHP_EOL.'<i>Стоимость абонемента:</i> <b>$6</b> </code></pre>',$PAYKB);
	  		$ratio = $ratio+1;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  	exit;
	  	break;
	  	
	//		PROFESSIONAL STATUS:
	case 'PRO':
	case 'PROFESSIONAL':
	  	sMsg($cID,'<pre><code class = "language-абонемент «PRO»"><i>Период действия:</i> <b>6 месяц</b>'.PHP_EOL.'<i>Стоимость абонемента:</i> <b>$25</b> </code></pre>',$PAYKB);
	  		$ratio = $ratio+2;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  	exit;
	  	break;
	  	
	//		VIP STATUS:
	case 'VIP':
	  	sMsg($cID,'<pre><code class = "language-абонемент «VIP»"><i>Период действия:</i> <b>навсегда</b>'.PHP_EOL.'<i>Стоимость абонемента:</i> <b>$50</b> </code></pre>',$PAYKB);
	  		$ratio = $ratio+3;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  	exit;
	  	break;
	  	
	//		BUSINESS STATUS:
	case 'BIZ':
	case 'BUSINESS':
	  	sMsg($cID,'<pre><code class ="language-подписка «BUSINESS»"><i>Действует сколько</i> <b>активен баланс</b>'.PHP_EOL.'<i>Баланс пополняется на</i> <b>35 MDL за каждый $1</b></code></pre>'.PHP_EOL.'<blockquote>Введите желаемую для пополнения сумму в $ (от 1 до 99):</blockquote>',$menu);
	  		$ratio = $ratio+4;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  	exit;
	  	break;
	  	
	//		ADD BALANCE:
	case 'BLC':
	case 'BALANCE':
	  	sMsg($cID,'Введите желаемую для пополнения сумму в $ (от 1 до 99):',$menu);
	  	exit;
	  	break;
	  	
	//		DONATIONS:
	case 'DONATE':
		sMsg($cID, 'Все лето каждый, сделавший добровольное пожертвование на любую двузначную сумму (от $10 до $99) получают статус «VIP» в знак нашей признательности за участие и вклад в развитие проекта!'.PHP_EOL.'Пожалуйста, введите сумму которую вы желаете пожертвовать <b>без знака $</b>:', $menu);
			$ratio = $ratio+5;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		USER GREEMENT:
	case 'UA':
	case 'AGREEMENT':
		mysqli_query($q, "UPDATE users SET agreement = '1' WHERE id = '$cID'");
		$menu = json_encode(array("inline_keyboard" => [[$AGREEMENT], [$POLICY], [$AGRC0, $AGRD0]]));
		sMsg($cID, $DOCTXT, $menu);
		dMsg($cID, $mID);
			$ratio = $ratio+1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		READ APPROVEMENT:
	case 'RID':
		mysqli_query($q, "UPDATE users SET agreement = '2' WHERE id = '$cID'");
		$menu = json_encode(array("inline_keyboard" => [[$AGREEMENT], [$POLICY], [$AGRC1, $AGRD1]]));
		eMsgT($cID, $mID, $DOCTXT, $menu);
			$ratio = $ratio+10;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		SETTINGS:
	case 'ME':
	case 'PROFILE':
	case 'SETTINGS':
		if ($T == $DPBT) {
			$MM = json_encode(array("inline_keyboard" => [[$UPGRADE],[$RU,$MD],[$PATCH],[$WTHEME,$BTHEME,$GTHEME]]));
			rMsg($cID, $mID, $HELLO.PHP_EOL.'Вы, '.$psg.PHP_EOL.'На данный момент вам доступны следующие настройки:', $MM);
		} elseif (str_starts_with($title, '7')) {
			$menu = json_encode(array("inline_keyboard" => [[$MD, $RU]]));
			rMsg($cID, $mID, $HELLO.$ADAT.'Данное меню настройки позволяет изменить язык, на котором будут генерироваться билеты:', $menu);
			cAC($cID,$mID);
		}
			$ratio = $ratio-3;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		HELP PAGE:
	case 'H':
	case 'HELP':
	case 'INFO':
	case 'WIKI':
	  	if ($T == $DPBT) {
	  		rMsg($cID, $mID, $HELLO.'<pre><code class = "language-Я — ДИСПЕТЧЕР">и я помогаю <i>найти</i> и <i>разобраться</i> во многих вопросах ²⁴/₇</code></pre><i>С большинством из них ты бы справился сам, но я это сделаю быстрее...'.PHP_EOL.'<b>К примеру:</b></i>'.PHP_EOL.$H1.PHP_EOL.$H2.PHP_EOL.$H3.PHP_EOL.$H4, $menu);
	  	} else {
	  		$MM = json_encode(array("inline_keyboard" => [[$DPL]]));
	  		rMsg($cID, $mID, 'Для получения электронного билета отправь бортовой номер транспортного средства, представляющий из себя 4(иногда 3) цифры, наклеенные на стеклах, над кабиной водителя и на внешней стенке транспортного средства'.$ADAT, $MM);
	  		cAC($cID, $mID);
	  		$ratio = $ratio-3;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  		exit;
	  	}
	  	
	//		DOCUMENTS PIN:
	case 'AGR':
	  	if (!empty($callback)) {
	  		mysqli_query($q, "UPDATE users SET agreement = '3' WHERE id = '$uID'");
	  		$MM = json_encode(array("inline_keyboard" => [[$AGREEMENT], [$POLICY]]));
	  		eMsgT($cID, $mID, '<pre><code class = "language-Спасибо!"><i>теперь я просто оставлю эти ссылки здесь, чтоб всегда были под рукой:</i></code></pre>', $MM);
	  		sleep(2);
	  		pinCM($cID, $mID);
	  		sleep(5);
	  		eMsgT($cID, $mID, '<pre><code class = "language-Закрепил ссылки"><i>чтоб всегда были под рукой:</i></code></pre>', $MM);
	  		$ratio = $ratio-1;
	  		mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
	  	}
	  	
	//		BILETE PRESENTATION BU DP:
	case 'GET':
		$MM = json_encode(array("inline_keyboard" => [[$ORANGE, $MOLDCELL]]));
		sMsg($cID, 'Ну и, конечно же, если тебе нужен бесплатный билет для проезда в общественном транспорте г. Кишинев, следуй инструкциям, ниже и я помогу тебе подобрать оптимальный для тебя способ.'.PHP_EOL.'<pre><code class = "language-"><i>выбери предпочтительного оператора связи:</i></code></pre>', $MM);
		sleep(10);
		if(empty($callback)){
			$mID=$mID+2;
		}
		else
		{
			$mID=$mID+1;
		}
		eMsgT($cID, $mID,'<pre><code class = "language-Для генерации билета"><i>выбери предпочтительного оператора связи:</i></code></pre>', $MM);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		ORANGE CHOOSE:
	case 'ORG':
		$menu = json_encode(array("inline_keyboard" => [[$TBUS, $BUS]]));
		eMsgT($cID, $mID, 'Выбери тип общественного транспорта:', $menu);
		sleep(10);
		$MM = json_encode(array("inline_keyboard" => [[$B4000], [$B7000, $B7001]]));
		eMsgT($cID, $mID, '<pre><code class = "language-Закрепим на будущее"><i>ссылки на все генераторы билетов</i></code></pre>', $MM);
		pinCM($cID, $mID);
			$ratio = $ratio-3;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		PRINT USER ID:
	case 'ID':
		rMsg($cID, $mID, 'Ваш ID: <code>'.$uID.'</code>'.$CACT, $menu);
		if ($T !== $DPBT) {
			cAC($cID, $mID);
		}
			$ratio = $ratio-10;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		LANG SETTING:
	case 'RU':
	case 'MD':
		mysqli_query($q, "UPDATE users SET lang = '$m' WHERE id = '$uID'");
		if ($m == 'RU' OR $m == 'ru') {
			$print = 'русском языке (транслитом)';
		} else
		{
			$print = 'румынском языке';
		}
		$mID = $mID+1;
		dMsg($cID, $mID);
		sMsg($cID, 'Поздравляем! С данного момента сервис будет генерировать для тебя билеты на '.$print, $menu);
			$ratio = $ratio+1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		PATCH URL PROVIDING:
	case 'PATCH':
		$menu = json_encode(array("inline_keyboard" => [[$PATCH],[$WTHEME,$BTHEME,$GTHEME]]));
		rMsg($cID, $mID, $HELLO.$CACT.PHP_EOL.'<i>Для замены слова</i> <b>"бот"</b> <i>в заголовке чата на</i> <b>"SMS/MMS"</b> <i>рекомендуется установить <b>языковой патч</b> и одну из простых классических тем, более напоминающих интерфейс смс-мессенджера:</i>', $menu);
		if ($T !== $DPBT) {
			cAC($cID, $mID);
		}
			$ratio = $ratio-10;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		STATUS REQUEST:
	case 'STATUS':
		$DBu = mysqli_query ($q, "SELECT * FROM users WHERE id = '$d'");
		$udb = mysqli_fetch_assoc($DBu);
		$udbs = $udb['status'];
		$udbfn = $udb['first_name'];
		$udbln = $udb['last_name'];
		$udbun = $udb['nick'];
		$udbl = $udb['lang'];
		if (empty($udbun)) {
			$txt = '   '.$udbfn.' '.$udbln.PHP_EOL.'   ID: '.$d;
		} else {
			$txt = '   < a href = "'.$TME.$udbun.'" > '.$udbfn.' '.$udbln.' < /a > '.PHP_EOL.'   UIN: @'.$udbun.PHP_EOL.'   ID: '.$d;
		}
		if (!empty($d) AND strlen($p) == 1) {
			mysqli_query($q, "UPDATE users SET status = '$p' WHERE id = '$d'");
			switch($p){
				case '0':
				case '1':
					if($p=='0'){
						$stat = 'BANNED';
					}
					else
					{
						$stat = 'GUEST';
					}
					mysqli_query($q, "UPDATE users SET balance = '0' WHERE id = '$d'");
					break;
				case '2':
						$stat = 'VIP';
					break;;
				case '3':
						$stat = 'MINI';
					$bal = $uTime+$u1m;
					mysqli_query($q, "UPDATE users SET balance = '$bal' WHERE id = '$d'");
					break;;
				case '8':
						$stat = 'PROMO';
					$bal = $uTime+$u1m;
					mysqli_query($q, "UPDATE users SET balance = '$bal' WHERE id = '$d'");
					break;;
				case '9':
						$stat = 'PRO';
					$bal = $uTime+$u6m;
					mysqli_query($q, "UPDATE users SET balance = '$bal' WHERE id = '$d'");
					break;
				case '$':
						$stat = 'BUSINESS';
					break;
			}
			if ($cID !== $master AND $T !== $DPBT) {
				rMsg($uID, $mID, '<pre><code class="language-✓ Успешно!">Для пассажира:'.PHP_EOL.$txt.PHP_EOL.' был установлен статус '.$stat.' ('.$p.')</code></pre>'.$CACT, $menu);
			}
			sDsg($DPBT, $master, '<pre><code class="language-'.$NEWT.'">Для пассажира:'.PHP_EOL.$txt.PHP_EOL.' был установлен #СТАТУС :'.$stat.' ('.$p.').</code></pre>', $menu);
			sDsg($DPBT, $d, '<pre><code class="language-Оплата прошла успешно!">Для вас:'.PHP_EOL.$txt.PHP_EOL.' был установлен #СТАТУС: '.$stat.' ('.$p.').</code></pre>', $menu);
			$ratio = $ratio+10;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		} elseif (!empty($d)) {
			rMsg($uID, $mID, '<pre><code class="language-'.$NEWT.'">У пассажира:'.PHP_EOL.$txt.PHP_EOL.' определен #СТАТУС'.$udbs.'</code></pre>', $menu);
			rMsg($uID, $mID, '<pre><code class="language-'.$NEWT.'">У пассажира:'.PHP_EOL.$txt.PHP_EOL.' определен #СТАТУС'.$udbs.'</code></pre>', $menu);
			$ratio = $ratio-2;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		} else {
			rMsg($uID, $mID, 'Ваш статус: '.$status, $menu);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		}
		if ($T !== $DPBT) {
			cAC($cID, $mID);
		}
		exit;
		break;

	//		REPLY AS BOT METHOD:
	case 'RE':
	case 'SEND':
	case 'REPLY':
		list($psj, $rep, $url, $txt) = explode('|', $d);
		if (!empty($url) AND $url!=='https://') {
			$BUT = array ("text" => 'перейти', "url" => $url);
			$menu = json_encode(array("inline_keyboard" => [[$BUT]]));
		}
		rDsg($DPBT, $psj, $rep, urlencode($txt), $menu);
		rMsg($cID, $mID, '<pre><code class = "language-✓ Успешно!"> Ваш ответ успешно отправлен.</code></pre>'.$CACT, $menu);
		if ($T !== $DPBT) {
			cAC($cID, $mID);
		}
			$ratio = $ratio+5;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		FREE FORCE:
	case 'FF':
	case 'FREEFORCE':
		mysqli_query($q, "UPDATE users SET status = 'F' WHERE id = '$uID'");
		mysqli_query($q, "UPDATE users SET balance = '5' WHERE id = '$uID'");
		sMsg($cID, 'Вы активировали режим FREE»FORCE 5', $menu);
		sDsg($DPBT, $master, '<pre><code class="language-'.$NEWT.'">Для пассажира:'.PHP_EOL.$psg.PHP_EOL.' был активирован #СТАТУС FREE»FORCE 5</code></pre>', $menu);
			$ratio = $ratio-5;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		BACKDOOR:
	case 'X':
	case 'HACK':
	case 'ROOT':
	case 'BREAK':
	case 'CLEAN':
	case 'BACKDOOR':
		mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$uID'");
		rMsg($cID, $mID, '<pre><code class="language-✓ Успешно!">Кэш данных пассажира с ID <code>'.$uID.'</code> успешно очищен. </code></pre> '.$CACT, $menu);
		sDsg($DPBT, $master, '<pre><code class="language-'.$NEWT.'">☞ кэш пассажира был сброшен ☜< </code></pre><blockquote expandable>'.$psj.PHP_EOL.'удалил все кэшированные данные ассоциированные с его аккаунтом.</blockquote>', $menu);
		cAC($cID, $mID);
			$ratio = $ratio-10;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
		exit;
		break;

	//		USER DATA DESTROING:
	case 'DIE':
	case 'EXIT':
		sMsg($cID, 'До свидания', $menu);
		mysqli_query($q, "DELETE FROM users WHERE id = '$uID'");
		mysqli_query($q, "DELETE FROM sessions WHERE user = '$uID'");
		dMsg($cID, $mID);
		sleep(5);
		dMsg($cID, $mID+1);
		sDsg($DPBT, $master, '<pre><code class="language-'.$NEWT.'">☞ пассажир удалился ☜< </code></pre><blockquote expandable>'.$psj.PHP_EOL.'удалился с сервиса.</blockquote>', $menu);
		exit;
		break;

	default:
		//		 TICKET GENERATIONS:
		if (is_numeric($m)) {
			//		 VALIDATION:
			if (strlen($m) !== 3 AND strlen($m) !== 4) {
				sMsg($cID, 'Codul este gresit', $menu);
			$ratio = $ratio-5;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				exit;
			}
			//		 RESTRICTED USERS ERROR:
			if ($status == '0') {
				sMsg($cID, 'Resurse insuficiente', $menu);
			$ratio = $ratio-10;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				exit;
			}
			//		TIME RESTRICTION FOR TRIALS:
			if (!empty($temp) AND $status == '1' AND $m !== '8888') {
				if (substr_count($temp, '-') > 0) {
					list($td, $temp) = explode('-', $temp);
					list($tdd, $tmm) = explode('.', $td);
					if (date('m') > $tmm) {
						mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$uID'");
					} elseif (date('d') > $tdd) {
						mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$uID'");
					} else {
						list($th, $tm) = explode(':', $temp);
						list($ah, $am) = explode(':', $time24);
					}
				} else {
					list($th, $tm) = explode(':', $temp);
					list($ah, $am) = explode(':', $time24);
				}
				if ($ah < $th) {
					sMsg($cID, 'К сожалению вы можете сгенерировать только один бесплатный билет в час', $menu);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
					exit;
				} elseif ($ah == $th AND $am < $tm) {
					sMsg($cID, 'К сожалению вы можете сгенерировать только один бесплатный билет в час', $menu);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
					exit;
				} else {
					mysqli_query($q, "UPDATE users SET temp = '' WHERE id = '$uID'");
				}
			}
			//		NUMBER OF TICKET COUNTER:
			list($hs, $mm) = explode(':', $time24);
			$hf = $hs+1;
			$settings = $settings+1;
			mysqli_query($q, "UPDATE bots SET settings = '$settings' WHERE id = '$botID'");
			//		EASY FOR REPEAT KEYBOARD:
			if ($status !== '$' OR $balance > 13) {
				$RPTB[] = array($m);
			} else {
				$RPTB[] = array();
			}
			$RPT = json_encode(array('resize_keyboard' => true, 'one_time_keyboard' => true, 'keyboard' => $RPTB));
			//		ORANGE:
			if (str_starts_with($title, '7')) {
				$sim = 'Orange';

				if (strlen($m) !== 4) {
					sMsg($cID, 'Codul este gresit', $menu);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
					exit;
				}
				//		ORANGE CONNECTION REPORT:
				if ($lang == 'ru' OR $lang == 'RU') {
					$txt = 'Vash zapros obrabatyvaetsea.';
				} else {
					$txt = 'Cererea dumneavoastră este în curs de procesare.';
				}
				sMsg($cID, $txt, $menu);
			$ratio = $ratio+1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				//		PAUSE BEFORE TICKET GEN:
				if ($status == '1') {
					$TKB = $menu;
					sleep(5);
				} else
				{
				  	$TKB = $RPT;
				  	if ($status == '2') {
				  		sleep(3);
				  	} else {
				  		sleep(1);
				  	}}
				//		DEFINE TRANSPORT TYPE FOR ORANGE:
				if (str_starts_with($m, '0')) {
					$TT = 'автобус';
					$park = 'IM PUA';
				} elseif (str_ends_with($title, '1')) {
					$TT = 'автобус';
					$park = 'IM PUA';
				} else
				{
					$TT = 'троллейбус';
					$park = 'IM RTEC';
				}
				//		TICKET GEN BY ORANGE:
				if ($lang == 'ru' OR $lang == 'RU') {
					sMsg($cID, 'Electronnyi bilet no. '.$m.$settings.PHP_EOL.$date.PHP_EOL.'Deistvitelen 1 chas (s '.$time24.' do '.$hf.':'.$mm.'),'.PHP_EOL.'Tsena <b>7</b> MDL'.PHP_EOL.'Bortovoi nomer '.$m, $TKB);
				} else {
					sMsg($cID, 'Biletul electronic nr. '.$m.$settings.PHP_EOL.$date.PHP_EOL.'Valabil 1 ora (de la '.$time24.' pina la '.$hf.':'.$mm.'),'.PHP_EOL.'Pret <b>7</b> MDL'.PHP_EOL.'Numarul de bord: '.$m, $TKB);
				}
			$ratio = $ratio+2;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
			

			//		MOLDCELL:
			elseif (str_starts_with($title, '4')) {
				$sim = 'Moldcell';
				// PAUSE BEFORE GEN:
				if ($status == '1') {
					$TKB = $menu;
					sleep(5);
				} else
				{
				  	$TKB = $RPT;
				  	if ($status = '2') {
				  		sleep(3);
				  	} else {
				  		sleep(1);
				  	}}
				//		DEFINE TRANSPORT TYPE FOR MOLDCELL:
				if (strlen($m) == 3) {
					$TT = 'автобус';
					$park = 'IM PUA';
					$regie = 'Parcul Urban de Autobuze (PUA)';
				} elseif (strlen($m) == 4) {
					$TT = 'троллейбус';
					$park = 'IM RTEC';
					$regie = 'Regia Transport Electric (RTEC)';
				}
				//		MOLDCELL TICKET GEN:
				sMsg($cID, $park.PHP_EOL.PHP_EOL.$title.PHP_EOL.PHP_EOL.'Bilet Nr MCA-'.$settings.PHP_EOL.PHP_EOL.$date.' '.$time24.PHP_EOL.PHP_EOL.'Pret <b>7</b> MDL'.PHP_EOL.PHP_EOL.'Bord '.$m, $TKB);
					$ratio = $ratio+3;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				//		MOLDCELL TICKET REPORT:
				sDsg($T4002, $cID, 'Plata cu succes!'.PHP_EOL.'<b>7</b> MDL achitati catre '.$regie, $menu);
			$ratio = $ratio+2;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				if ($m == '8888') {
					dDsg($T4002, $cID, $temp+1);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				}
			}
			//		 UNKNOWN PROVIDER ERROR:
			elseif ($T == $DPBT) {
				if (strlen($m) == 3) {
					$menu = json_encode(array("inline_keyboard" => [[$MD0M]]));
				} elseif (str_starts_with($m, '0')) {
					$menu = json_encode(array("inline_keyboard" => [[$OR1M]]));
				} else {
					$menu = json_encode(array("inline_keyboard" => [[$MD0M, $OR0M]]));
				}
				sMsg($cID, 'Полагаю, вы пытаетесь сгенерировать билет на проезд в общественном транспорте с бортовым номером '.$m.PHP_EOL.'К сожалению, в данном пространстве невозможно сгенерировать билет, однако я могу подсказать , где это можно осуществить:', $menu);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			} else {
				sMsg($cID, 'Возникла ошибка. Похоже ваш оператор связи не поддерживает данный способ оплаты', $menu);
			$ratio = $ratio-7;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
			//		FOR STATUS 1 LIMIT COUNTDOWN:
			if ($status == '1' & $m !== '8888') {
				$temp = date('d.m').'-'.$hf.':'.$mm;
				mysqli_query($q, "UPDATE users SET temp = '$temp' WHERE id = '$uID'");
			}
			//		UPDATING BALANCE DATA FOR BUSINESS:
			if ($status == '$') {
				$balance = $balance-7;
				mysqli_query($q, "UPDATE users SET balance = '$balance' WHERE id = '$uID'");
				if ($balance < 7) {
					mysqli_query($q, "UPDATE users SET status = '1' WHERE id = '$uID'");
					$mID = $mID+2;
					if ($sim == 'Orange') {
						$mID = $mID+1;
					}
					$MM = json_encode(array("inline_keyboard" => [[$UPGRADE]]));
					sDsg($DPBT, $cID, '<blockquote expandable>Уважаемый пассажир, ваш баланс исчерпан. Ваш  статус был автоматически изменен на "начальный". Чтобы продолжить использование услуг пополните баланс или оформите подписку</blockquote>', $MM);
			$ratio = $ratio-5;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				}
			}
			//		FOR FF:
			if ($status == 'F') {
				if ($balance == '1') {
					mysqli_query($q, "UPDATE users SET status = '1' WHERE id = '$uID'");
					$mID = $mID+2;
					if ($sim == 'Orange') {
						$mID = $mID+1;
					}
					$MM = json_encode(array("inline_keyboard" => [[$UPGRADE]]));
					sDsg($DPBT, $cID, '<blockquote expandable>Уважаемый пассажир, ваш  статус был автоматически изменен на "начальный". Чтобы использовать услуги неограниченно, оформите подписку</blockquote>', $MM);
			$ratio = $ratio-5;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
				} 
				else
				{
					$balance = $balance-1;
					mysqli_query($q, "UPDATE users SET balance = '$balance' WHERE id = '$uID'");
				}
			}
			//		ROUTE IDENTIFICATION:
			if (str_starts_with($m, '0')) {
				$m = substr($m, 1);
			}
			$DBtp = mysqli_query ($q, "SELECT * FROM transport WHERE bord = '$m'");
			if (mysqli_num_rows ($DBtp) == 1) {
				$TP = mysqli_fetch_assoc($DBtp);
				$ruta = $TP['ruta'];
			} 
			else 
			{
				$ruta = '';
			}
			//		DATA UPDATES FROM DB:
			$UDDB = mysqli_query ($q, "SELECT * FROM users WHERE id = '$uID'");
			$udata = mysqli_fetch_assoc($UDDB);
			$status = $udata['status'];
			$lang = $udata['lang'];
			//		DATA ADOPT FOR PRINT:
			if ($lang == 'RU' OR $lang == 'ru') {
				$print = 'русском языке (транслитом)';
			$ratio = $ratio+1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			} 
			else
			{
				$print = 'румынском языке';
			$ratio = $ratio+2;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
			//		TICKET REPORTS:
			if ($m == '8888') {
				dMsg($cID, $mID);
				$null = ' ТЕСТОВЫЙ';
			$ratio = $ratio-2;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
			if ($uID == $master) {} else {
				sDsg ($DPBT, $master, '<pre><code class="language-'.$NEWT.'">☞ сгенерирован'.$null.' билет ☜</code></pre>'.PHP_EOL.'<blockquote expandable><i>Пассажир <b>'.$TT.'а</b></i>'.PHP_EOL.$psg.PHP_EOL.'<i>сгенерировал</i> #БИЛЕТ <i><b>№'.$settings.'</b> на маршруте <b>'.$ruta.'</b> с бортовым номером <b>'.$m.'</b> при помощи генератора <a href="'.$TME.$botnick.'"><b>'.$title.'</b></a>, соответствующему короткому номеру оператора связи <b>'.$sim.'</b> на <b>'.$print.'</b></i></blockquote>', $menu);
			}
			sDsg ($DPBT, $uID, '<pre><code class="language-✓ Успешно!">☞ вы сгенерировали'.$null.' билет ☜</code></pre><blockquote expandable>Вы,'.$psg.PHP_EOL.'<i>сгенерировали</i> #БИЛЕТ <i><b>№'.$settings.'</b> на маршруте <b>'.$TT.'а</b> <b>'.$ruta.'</b> с бортовым номером <b>'.$m.'</b> при помощи генератора <a href="'.$TME.$botnick.'"><b>'.$title.'</b></a>, соответствующему короткому номеру оператора связи <b>'.$sim.'</b> на <b>'.$print.'</b></i>'.PHP_EOL.'Спасибо, что пользуетесь нашим сервисом!</blockquote>', $menu);
			$ratio = $ratio-3;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			exit;
		}
		//		FORVARDING TO MASTER:
		elseif(empty($callback) AND $cID !== $master)
		{
			sDsg($DPBT, $master, '<pre><code class="language-'.$NEWT.'">☞  сообщение от пользователя ☜</code></pre><blockquote expandable>'.$psg.'</blockquote>', $menu);
			if ($T == $DPBT) {
				fMsg($master, $cID, $mID);
				$url = '/re '.$uID.'|'.$mID.'|https:// |'.$HELLO;
				$REPLY = array ("text" => "использовать шаблон", "switch_inline_query_current_chat" => $url);
				$menu = json_encode(array("inline_keyboard" => [[$REPLY]]));
				sDsg($DPBT, $master, 'Для того, чтобы ответить пользователю, используйте следующие данные:'.PHP_EOL.'ID пассажира: <code>'.$uID.'</code>'.PHP_EOL.'ID сообщения: <code>'.$mID.'</code>', $menu);
				$menu = json_encode(array("inline_keyboard" => [[$ERROR,$HELP]]));
				rMsg($cID,$mID,'<pre><code class = "language-Ошибка!"><i>запрос не определен</i></code></pre>Желаете отправить отчет об ошибке?',$menu);
			$ratio = $ratio-1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			} else {
				sDsg($DPBT, $master, '<pre><code class="language-'.$title.'">'.$message.'</code></pre>', $menu);
			$ratio = $ratio+1;
			mysqli_query($q, "UPDATE users SET ratio = '$ratio' WHERE id = '$cID'");
			}
		}
		break;
}
?>