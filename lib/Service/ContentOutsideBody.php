<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Alex
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\MailContentAfterBodyFix\Service;

class ContentOutsideBody {
	// Tags in here do not count. Like in browsers, an unclosed one reaches until the end.
	private const OPAQUE = '~<!--.*?(?:-->|\z)|<(style|script|title|xml|noscript)\b[^>]*>.*?(?:</\1\s*>|\z)~is';
	private const DOCUMENT_TAGS = '~<!DOCTYPE[^>]*>|<\?[^>]*>|</?(?:html|head|body)\b[^>]*>|<(?:meta|link|base)\b[^>]*>~i';

	/**
	 * Mail only shows what is between <body> and </body>. Move content from before and
	 * after into the body. Emails without such content are returned unchanged.
	 */
	public static function moveIntoBody(string $html): string {
		// Conditionals like <![endif]> can stand between the tags. Mail removes them as well.
		$clean = preg_replace('/<!\[\s*(?:end)?if\b[^\]]*\]\s*>/i', '', $html) ?? $html;
		// Blank out what does not count, but keep all positions
		$tags = preg_replace_callback(self::OPAQUE, static fn (array $match) => str_repeat(' ', strlen($match[0])), $clean);
		if ($tags === null
			|| preg_match('~<body\b[^>]*>~i', $tags, $open, PREG_OFFSET_CAPTURE) !== 1
			|| preg_match('~</body\s*>~i', $tags, $close, PREG_OFFSET_CAPTURE, $open[0][1]) !== 1) {
			return $html;
		}
		$bodyStart = $open[0][1] + strlen($open[0][0]);
		$bodyEnd = $close[0][1];

		$before = self::withoutDocumentTags(substr($clean, 0, $open[0][1]));
		$after = self::withoutDocumentTags(substr($clean, $bodyEnd + strlen($close[0][0])));
		$showBefore = self::isVisible($before);
		$showAfter = self::isVisible($after);
		if (!$showBefore && !$showAfter) {
			return $html;
		}
		return ($showBefore ? '<html>' . $open[0][0] . $before : substr($clean, 0, $bodyStart))
			. substr($clean, $bodyStart, $bodyEnd - $bodyStart)
			. ($showAfter ? $after : '')
			. '</body></html>';
	}

	/**
	 * Styles stay, as Mail collects them from the whole email
	 */
	private static function withoutDocumentTags(string $html): string {
		$html = preg_replace_callback(
			self::OPAQUE,
			static fn (array $match) => strtolower($match[1] ?? '') === 'style' ? $match[0] : '',
			$html,
		) ?? $html;
		return trim(preg_replace(self::DOCUMENT_TAGS, '', $html) ?? $html);
	}

	private static function isVisible(string $html): bool {
		$html = preg_replace(self::OPAQUE, '', $html) ?? $html;
		if (stripos($html, '<img') !== false) {
			return true;
		}
		$text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
		return trim(str_replace("\u{A0}", ' ', $text)) !== '';
	}
}
