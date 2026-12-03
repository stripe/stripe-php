<?php

namespace Stripe\Util;

/**
 * Holds credentials outside object properties to keep them out of dumps.
 *
 * @internal
 */
final class Secret
{
    /** @var array<int, string> */
    private static $values = [];

    /** @var int */
    private static $nextHandle = 0;

    /** @var int */
    private $handle;

    /** @var string */
    private $display;

    public function __construct(
        #[\SensitiveParameter]
        string $value,
        bool $apiKey = false
    ) {
        $this->handle = self::$nextHandle++;
        self::$values[$this->handle] = $value;
        $this->display = $apiKey ? self::redactApiKey($value) : '[redacted]';
    }

    /**
     * @template T
     *
     * @param T $value
     *
     * @return self|T
     */
    public static function protect(
        #[\SensitiveParameter]
        $value,
        bool $apiKey = false
    ) {
        return \is_string($value) ? new self($value, $apiKey) : $value;
    }

    /**
     * @template T
     *
     * @param self|T $value
     *
     * @return string|T
     */
    public static function unwrap($value)
    {
        return $value instanceof self ? $value->reveal() : $value;
    }

    public function reveal(): string
    {
        if (!isset(self::$values[$this->handle])) {
            throw new \LogicException('This value was unserialized without its secret. Set it again before using it.');
        }

        return self::$values[$this->handle];
    }

    public function redacted(): string
    {
        return $this->display;
    }

    public static function redactApiKey(
        #[\SensitiveParameter]
        string $value
    ): string {
        if (1 !== \preg_match('/\A((?:sk|rk|pk)_(?:(?:test|live)_)?)([a-zA-Z0-9]{5,})\z/', $value, $matches)) {
            return '[redacted]';
        }

        return $matches[1] . \str_repeat('*', \strlen($matches[2]) - 4) . \substr($matches[2], -4);
    }

    public function __clone()
    {
        $oldHandle = $this->handle;
        $this->handle = self::$nextHandle++;
        if (isset(self::$values[$oldHandle])) {
            self::$values[$this->handle] = self::$values[$oldHandle];
        }
    }

    public function __destruct()
    {
        if (isset($this->handle)) {
            unset(self::$values[$this->handle]);
        }
    }

    public function __debugInfo(): array
    {
        return ['value' => $this->display];
    }

    public function __serialize(): array
    {
        return ['display' => $this->display];
    }

    public function __unserialize(array $data): void
    {
        $this->__destruct();
        $this->handle = self::$nextHandle++;
        $display = $data['display'] ?? null;
        $this->display = \is_string($display) && 1 === \preg_match('/\A(?:sk|rk|pk)_(?:(?:test|live)_)?\*+[a-zA-Z0-9]{4}\z/', $display)
            ? $display
            : '[redacted]';
    }
}
