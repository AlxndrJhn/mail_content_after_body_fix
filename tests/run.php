<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use OCA\MailContentAfterBodyFix\Service\TrailingContent;

require __DIR__ . '/../lib/Service/TrailingContent.php';

function check(string $name, string $expected, string $html): void {
	$actual = TrailingContent::moveIntoBody($html);
	if ($expected !== $actual) {
		echo "FAIL $name\n$actual\n";
		exit(1);
	}
	echo "ok   $name\n";
}

$normal = '<html><body><p>a</p></body></html>';
check('keeps normal emails', $normal, $normal);
check('keeps space at the end', "$normal\r\n ", "$normal\r\n ");
check('keeps emails without a body', '<p>a</p>', '<p>a</p>');
check('keeps an empty email', '', '');
check('moves content', '<html><body><p>a</p><p>b</p></body></html>', "$normal<p>b</p>");
check('ignores case and space', '<body>a<p>b</p></body></html>', "<body>a</BODY >\n</HTML><p>b</p>");
check('merges a second document', '<html><body><p>a</p><p>b</p></body></html>', "$normal<!DOCTYPE html><html lang=\"en\"><body class=\"x\"><p>b</p></body></html>");
check('finds the end behind a conditional', '<body>a<p>b</p></body></html>', '<body>a</body><![endif]></html><p>b</p>');
