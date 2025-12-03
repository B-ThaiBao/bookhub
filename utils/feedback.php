<?php
// utils/feedback.php
declare(strict_types=1);

function feedbacks_count(PDO $db): int {
	return (int)$db->query('SELECT COUNT(*) FROM feedbacks')->fetchColumn();
}

function feedbacks_chunk(PDO $db, int $offset = 0, int $limit = 12): array {
	$offset = max(0, $offset);
	$limit  = max(1, min(60, $limit));
	$sql = 'SELECT id, name, email, subject, message
	FROM feedbacks
	ORDER BY id DESC
	LIMIT :lim OFFSET :off';
	$st = $db->prepare($sql);
	$st->bindValue(':lim', $limit, PDO::PARAM_INT);
	$st->bindValue(':off', $offset, PDO::PARAM_INT);
	$st->execute();
	return $st->fetchAll(PDO::FETCH_ASSOC);
}

function feedback_create(PDO $db, string $name, string $email, string $subject, string $message): array {
	$name = trim($name);
	$email = trim($email);
	$subject = trim($subject);
	$message = trim($message);

	if ($name === '' || $email === '' || $subject === '' || $message === '') {
		return [false, 'All fields are required.'];
	}
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		return [false, 'Email is invalid.'];
	}
	if (mb_strlen($name) > 255 || mb_strlen($email) > 255 || mb_strlen($subject) > 255) {
		return [false, 'Name/Email/Subject must be ≤ 255 chars.'];
	}

	$st = $db->prepare('INSERT INTO feedbacks (name, email, subject, message) VALUES (?,?,?,?)');
	$st->execute([$name, $email, $subject, $message]);

	return [true, 'Thanks! Your message has been sent.'];
}
