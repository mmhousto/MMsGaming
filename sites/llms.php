<?php
/*
 * sites.mms-gaming.com/llms.txt (see .htaccess): the landing page as Markdown
 * for AI systems, following https://llmstxt.org.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/sites.php';

sites_cacheable();
header('Content-Type: text/plain; charset=utf-8');
echo sites_markdown();
