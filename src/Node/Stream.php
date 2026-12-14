<?php
declare(strict_types=1);

namespace Node\Stream;

// Event-only stream placeholder used by the constructors below. It tracks
// close/error state but does not buffer, transform, or deliver chunks. Existing
// stream objects are handled through their methods or callable properties.
if (!\class_exists(MockStream::class, false)) {
    class MockStream
    {
        public bool $streamClosed = false;
        public mixed $streamErr = null;
        public bool $streamDestroyed = false;

        /** @var array<string, list<callable>> */
        public array $handlers = [];

        public function on(string $event, callable $callback): self
        {
            $this->handlers[$event][] = $callback;
            return $this;
        }

        public function emit(string $event, mixed ...$args): bool
        {
            foreach ($this->handlers[$event] ?? [] as $callback) {
                $callback(...$args);
            }
            return true;
        }

        public function pipe(mixed $stream): mixed
        {
            return $stream;
        }

        public function write(mixed $chunk, ?string $encoding = null): bool
        {
            return true;
        }

        public function end(): void
        {
            $this->streamClosed = true;
            $this->emit('finish');
        }

        public function destroy(mixed $err = null): void
        {
            $this->streamDestroyed = true;
            if ($err !== null) {
                $this->streamErr = $err;
            }
        }
    }
}

function writeWithCallback(mixed $stream, mixed $chunk, callable $callback): bool
{
    if ($stream instanceof MockStream) {
        if ($stream->streamErr !== null) {
            $callback($stream->streamErr);
            return false;
        }
        if ($stream->streamClosed) {
            $callback(new \Exception('write after end'));
            return false;
        }
        $callback(null);
        return true;
    }
    if (\is_object($stream)) {
        if (\method_exists($stream, 'write')) {
            $stream->write($chunk);
        } elseif (isset($stream->write) && \is_callable($stream->write)) {
            $method = $stream->write;
            $method($chunk);
        }
    }
    $callback(null);
    return true;
}

function writeStringImpl(mixed $stream, string $string, string $encoding): bool
{
    if ($stream instanceof MockStream) {
        return true;
    }
    if (\is_object($stream)) {
        if (\method_exists($stream, 'write')) {
            $stream->write($string);
            return true;
        }
        if (isset($stream->write) && \is_callable($stream->write)) {
            $method = $stream->write;
            $method($string);
            return true;
        }
    }
    return true;
}

function endImpl(mixed $stream): void
{
    if ($stream instanceof MockStream) {
        $stream->streamClosed = true;
        $stream->emit('finish');
        return;
    }
    if (\is_object($stream)) {
        if (\method_exists($stream, 'end')) {
            $stream->end();
        } elseif (isset($stream->end) && \is_callable($stream->end)) {
            $method = $stream->end;
            $method();
        }
    }
}

function endCbImpl(mixed $stream, callable $callback): void
{
    if ($stream instanceof MockStream) {
        $stream->streamClosed = true;
        $stream->emit('finish');
        $callback($stream->streamErr);
        return;
    }
    if (\is_object($stream)) {
        if (\method_exists($stream, 'end')) {
            $stream->end();
        } elseif (isset($stream->end) && \is_callable($stream->end)) {
            $method = $stream->end;
            $method();
        }
    }
    $callback(null);
}

function setEncodingImpl(mixed $stream, string $encoding): void {}

function readChunkImpl(callable $useBuffer, callable $useString, mixed $chunk): mixed
{
    if (\is_string($chunk)) {
        return $useString($chunk);
    }
    return $useBuffer($chunk);
}

function readableImpl(mixed $stream): bool
{
    return true;
}

function readableEndedImpl(mixed $stream): bool
{
    return false;
}

function readableFlowingImpl(mixed $stream): bool
{
    return false;
}

function readableHighWaterMarkImpl(mixed $stream): bool
{
    return false;
}

function readableLengthImpl(mixed $stream): bool
{
    return false;
}

function resumeImpl(mixed $stream): void
{
    if (\is_object($stream) && \method_exists($stream, 'resume')) {
        $stream->resume();
    }
}

function pauseImpl(mixed $stream): void
{
    if (\is_object($stream) && \method_exists($stream, 'pause')) {
        $stream->pause();
    }
}

function isPausedImpl(mixed $stream): bool
{
    return \is_object($stream) && \method_exists($stream, 'isPaused') ? (bool) $stream->isPaused() : false;
}

function pipeImpl(mixed $source, mixed $destination): void
{
    if (\is_object($source) && \method_exists($source, 'pipe')) {
        $source->pipe($destination);
    }
}

function pipeCbImpl(mixed $source, mixed $destination, object $options): void
{
    if (\is_object($source) && \method_exists($source, 'pipe')) {
        $source->pipe($destination);
    }
}

function unpipeAllImpl(mixed $stream): void
{
    if (\is_object($stream) && \method_exists($stream, 'unpipe')) {
        $stream->unpipe();
    }
}

function unpipeImpl(mixed $source, mixed $destination): void
{
    if (\is_object($source) && \method_exists($source, 'unpipe')) {
        $source->unpipe($destination);
    }
}

function readImpl(mixed $stream): mixed
{
    return \is_object($stream) && \method_exists($stream, 'read') ? $stream->read() : null;
}

function readSizeImpl(mixed $stream, int $size): mixed
{
    return \is_object($stream) && \method_exists($stream, 'read') ? $stream->read($size) : null;
}

function writeImpl(mixed $stream, mixed $buffer): bool
{
    if ($stream instanceof MockStream) {
        return true;
    }
    if (\is_object($stream)) {
        if (\method_exists($stream, 'write')) {
            $stream->write($buffer);
        } elseif (isset($stream->write) && \is_callable($stream->write)) {
            $method = $stream->write;
            $method($buffer);
        }
    }
    return true;
}

function writeCbImpl(mixed $stream, mixed $buffer, callable $callback): bool
{
    return writeWithCallback($stream, $buffer, $callback);
}

function writeStringCbImpl(mixed $stream, string $string, string $encoding, callable $callback): bool
{
    return writeWithCallback($stream, $string, $callback);
}

function corkImpl(mixed $stream): void
{
    if (\is_object($stream) && \method_exists($stream, 'cork')) {
        $stream->cork();
    }
}

function uncorkImpl(mixed $stream): void
{
    if (\is_object($stream) && \method_exists($stream, 'uncork')) {
        $stream->uncork();
    }
}

function setDefaultEncodingImpl(mixed $stream, string $encoding): void
{
    if (\is_object($stream) && \method_exists($stream, 'setDefaultEncoding')) {
        $stream->setDefaultEncoding($encoding);
    }
}

function writeableImpl(mixed $stream): bool
{
    return true;
}

function writeableEndedImpl(mixed $stream): bool
{
    return $stream instanceof MockStream ? $stream->streamClosed : false;
}

function writeableCorkedImpl(mixed $stream): bool
{
    return false;
}

function erroredImpl(mixed $stream): bool
{
    return $stream instanceof MockStream && $stream->streamErr !== null;
}

function writeableFinishedImpl(mixed $stream): bool
{
    return $stream instanceof MockStream ? $stream->streamClosed : false;
}

function writeableHighWaterMarkImpl(mixed $stream): float
{
    return 0.0;
}

function writeableLengthImpl(mixed $stream): float
{
    return 0.0;
}

function writeableNeedDrainImpl(mixed $stream): bool
{
    return false;
}

function destroyImpl(mixed $stream): void
{
    if ($stream instanceof MockStream) {
        $stream->streamDestroyed = true;
        return;
    }
    if (\is_object($stream)) {
        if (\method_exists($stream, 'destroy')) {
            $stream->destroy();
        } elseif (isset($stream->destroy) && \is_callable($stream->destroy)) {
            $method = $stream->destroy;
            $method();
        }
    }
}

function destroyErrorImpl(mixed $stream, mixed $error): void
{
    if ($stream instanceof MockStream) {
        $stream->streamDestroyed = true;
        $stream->streamErr = $error;
        return;
    }
    if (\is_object($stream)) {
        if (\method_exists($stream, 'destroy')) {
            $stream->destroy($error);
        } elseif (isset($stream->destroy) && \is_callable($stream->destroy)) {
            $method = $stream->destroy;
            $method($error);
        }
    }
}

function closedImpl(mixed $stream): bool
{
    return $stream instanceof MockStream ? $stream->streamClosed : false;
}

function destroyedImpl(mixed $stream): bool
{
    return $stream instanceof MockStream ? $stream->streamDestroyed : false;
}

function allowHalfOpenImpl(mixed $stream): bool
{
    return false;
}

function pipelineImpl(mixed $source, array $transforms, mixed $destination, callable $callback): void
{
    $callback(null);
}

function readableFromStrImpl(string $string, string $encoding): MockStream
{
    return new MockStream();
}

function readableFromBufImpl(mixed $buffer): MockStream
{
    return new MockStream();
}

function newPassThrough(): MockStream
{
    return new MockStream();
}
