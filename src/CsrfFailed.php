<?php // src/CsrfFailed.php
declare(strict_types=1);

namespace KipSaaS;

/**
 * A form posted a token the session does not hold: a stale tab, an expired
 * session, or a forgery. The visitor's fault or nobody's, never the
 * server's, so the control app answers it with a 403 and a reload hint.
 * Extends RuntimeException so callers catching that type keep working.
 */
final class CsrfFailed extends \RuntimeException
{
}
