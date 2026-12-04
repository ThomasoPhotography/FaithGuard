<?php

namespace FaithGuard\Auth;

final class Visitor
{
    public static function isAutomated(): bool
    {
        $userAgent = isset($_SERVER['HTTP_USER_AGENT']) && is_string($_SERVER['HTTP_USER_AGENT'])
            ? $_SERVER['HTTP_USER_AGENT']
            : '';

        return $userAgent !== ''
            && preg_match(
                '/(?:bot|crawler|spider|slurp|crawl|fetcher|monitor|scrapy|headless|'
                . 'gptbot|chatgpt|claudebot|claude-web|perplexity|google-extended|'
                . 'anthropic-ai|bytespider|meta-externalagent|facebookexternalhit|'
                . 'amazonbot|applebot|cohere-ai|ccbot|youbot|omgilibot|diffbot|'
                . 'ai2bot|ai[\s_-]?agent|agentic|llm|openai|oai-|mistral|deepseek|'
                . 'gemini|copilot|claude-user|chatgpt-user|perplexity-user|langchain|'
                . 'llama|vertexbot|searchbot)/i',
                $userAgent
            ) === 1;
    }

    public static function isPrivatePath(string $path): bool
    {
        return preg_match('#\A/(?:admin|account)(?:\.php)?(?:/|$)#i', $path) === 1;
    }

    public static function isAuthPath(string $path): bool
    {
        return preg_match('#\A/auth(?:\.php|/|$)#i', $path) === 1;
    }
}
