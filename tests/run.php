<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

use OCA\MailContentAfterBodyFix\Service\ContentOutsideBody;

require __DIR__ . '/../lib/Service/ContentOutsideBody.php';

function check(string $name, string $expected, string $html): void {
	$actual = ContentOutsideBody::moveIntoBody($html);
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
check('removes the title of a second document', '<html><body><p>a</p><p>b</p></body></html>', "$normal<html><head><meta charset=\"utf-8\"><title>T</title></head><body><p>b</p></body></html>");
check('moves content after the body only', '<html><body>a<p>b</p></body></html>', '<html><body>a</body><p>b</p></html>');

$notice = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Email notice</title></head><body class="n"><p>n</p></body></html>';
check('moves content before the document', '<html><body class="n"><h3>Report</h3><p>n</p></body></html>', "<h3>Report</h3>\n$notice\n");
check('moves content from both sides', '<html><body class="n"><h3>Report</h3><p>n</p><p>b</p></body></html>', "<h3>Report</h3>$notice<p>b</p>");
check('keeps styles', '<html><body><style><!-- p {} --></style><p>x</p>a</body></html>', '<style><!-- p {} --></style><p>x</p><html><body>a</body></html>');
check('moves an image', '<html><body><img src="cid:a">a</body></html>', '<img src="cid:a"><html><body>a</body></html>');
check('handles an unclosed head', '<html><head><meta charset="utf-8"><body><p>a</p><p>b</p><p>c</p></body></html>', '<html><head><meta charset="utf-8"><body><p>a</p></body></html><p>b</p><html><head><title>T</title></head><body><p>c</p></body></html>');

foreach ([
	'a complete document' => $notice,
	'an XML declaration' => '<?xml version="1.0"?>' . $notice,
	'styles, scripts and Office settings in the head' => '<html><head><style>p { color: red }</style><script>var a = "<body>"</script><xml><o:PixelsPerInch>96</o:PixelsPerInch></xml></head><body>a</body></html>',
	'body tags in comments' => '<html><head></head><!--[if mso]><body class="mso">x</body><![endif]--><!--[if !mso]><!--><body><!--<![endif]-->a</body></html>',
	'comments and spaces around the document' => "<!-- a -->&nbsp;\n<html><body>a</body></html><!-- b --> &nbsp;",
	'an unclosed comment' => '<p>a</p><!-- <html><body>b</body></html>',
	'a body that is not closed' => '<p>a</p><html><body>b',
] as $name => $html) {
	check("does not change $name", $html, $html);
}

$start = microtime(true);
ContentOutsideBody::moveIntoBody(str_repeat('<!--', 250000) . $notice);
ContentOutsideBody::moveIntoBody(str_repeat('<p>a</p>', 250000) . $notice);
if (microtime(true) - $start > 2) {
	echo "FAIL is fast with large emails\n";
	exit(1);
}
echo "ok   is fast with large emails\n";
