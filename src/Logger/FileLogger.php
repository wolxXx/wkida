<?php

namespace App\Logger;

use Psr\Log\AbstractLogger;
use Psr\Log\LogLevel;

class FileLogger extends AbstractLogger
{
    private string $logFile;

    public function __construct(string $logFile)
    {
        $this->logFile = $logFile;

        // Create log directory if it doesn't exist
        $logDir = dirname($logFile);
        if (!is_dir($logDir) && $logDir !== '') {
            mkdir($logDir, 0777, true);
        }
    }

    /**
     * Logs with an arbitrary level.
     *
     * @param mixed  $level
     * @param string|\Stringable $message
     * @param array $context
     *
     * @return void
     */
    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $timestamp = new \DateTime();
        $timestampFormat = $timestamp->format('Y-m-d H:i:s');

        // Convert message to string
        $messageStr = (string) $message;

        // Format the message with context
        $interpolatedMessage = $this->interpolate($messageStr, $context);

        // Check if the message was changed by interpolation
        $messageChanged = ($interpolatedMessage !== $messageStr);

        // If the message wasn't changed and we have context, append it as JSON
        if (!$messageChanged && !empty($context)) {
            $interpolatedMessage .= ' ' . json_encode($context);
        }

        // Format the log line
        $logLine = sprintf(
            "[%s] %s: %s" . PHP_EOL,
            $timestampFormat,
            strtoupper($level),
            $interpolatedMessage
        );

        // Append to the log file
        file_put_contents($this->logFile, $logLine, FILE_APPEND);
    }

    /**
     * Interpolates context values into the message placeholders.
     *
     * @param string $message
     * @param array $context
     * @return string
     */
    private function interpolate(string $message, array $context = []): string
    {
        // Build a replacement array with braces around the context keys
        $replace = [];
        foreach ($context as $key => $val) {
            if ($val === null || is_scalar($val) || (is_object($val) && method_exists($val, '__toString'))) {
                $replace['{' . $key . '}'] = $val;
            } elseif (is_object($val)) {
                $replace['{' . $key . '}'] = '[object ' . get_class($val) . ']';
            } elseif (is_array($val)) {
                $replace['{' . $key . '}'] = json_encode($val);
            } else {
                $replace['{' . $key . '}'] = '[' . gettype($val) . ']';
            }
        }

        // Interpolate replacement values into the message and return
        return strtr($message, $replace);
    }
}
