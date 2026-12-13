<?php

$exports = [];

// Event-only stream placeholder used by the constructors below. It tracks
// close/error state but does not buffer, transform, or deliver chunks. Existing
// stream objects are handled through their methods or callable properties.
if (!\class_exists(MockStream::class, false)) {
    class MockStream
    {
        public $streamClosed = false;
        public $streamErr = null;
        public $streamDestroyed = false;
        public $handlers = [];

        public function on($event, $callback)
        {
            $this->handlers[$event][] = $callback;
            return $this;
        }
        public function emit($event, ...$args)
        {
            foreach ($this->handlers[$event] ?? [] as $callback) {
                $callback(...$args);
            }
            return true;
        }
        public function pipe($stream)
        {
            return $stream;
        }
        public function write($chunk, $encoding = null)
        {
            return true;
        }
        public function end()
        {
            $this->streamClosed = true;
            $this->emit('finish');
        }
        public function destroy($err = null)
        {
            $this->streamDestroyed = true;
            if ($err !== null) {
                $this->streamErr = $err;
            }
        }
    }
}

$exports['writeStringImpl'] = function ($stream, $string, $encoding) {
    if ($stream instanceof MockStream) {
        return true;
    }
    if (method_exists($stream, 'write')) {
        $stream->write($string);
        return true;
    }
    if (isset($stream->write) && is_callable($stream->write)) {
        $method = $stream->write;
        $method($string);
        return true;
    }
    return true;
};

$exports['endImpl'] = function ($stream) {
    if ($stream instanceof MockStream) {
        $stream->streamClosed = true;
        $stream->emit('finish');
        return;
    }
    if (method_exists($stream, 'end')) {
        $stream->end();
    } elseif (isset($stream->end)) {
        $method = $stream->end;
        $method();
    }
};

$exports['endCbImpl'] = function ($stream, $callback) {
    if ($stream instanceof MockStream) {
        $stream->streamClosed = true;
        $stream->emit('finish');
        $callback($stream->streamErr);
        return;
    }
    if (method_exists($stream, 'end')) {
        $stream->end();
    } elseif (isset($stream->end)) {
        $method = $stream->end;
        $method();
    }
    $callback(null);
};

$exports['setEncodingImpl'] = function ($stream, $encoding) {};

$exports['readChunkImpl'] = function ($useBuffer, $useString, $chunk) {
    if (is_string($chunk)) {
        return $useString($chunk);
    }
    return $useBuffer($chunk);
};

$exports['readableImpl'] = function ($stream) {
    return true;
};

$exports['readableEndedImpl'] = function ($stream) {
    return false;
};

$exports['readableFlowingImpl'] = function ($stream) {
    return false;
};

$exports['readableHighWaterMarkImpl'] = function ($stream) {
    return 0;
};

$exports['readableLengthImpl'] = function ($stream) {
    return 0;
};

$exports['resumeImpl'] = function ($stream) {
    if (method_exists($stream, 'resume')) {
        $stream->resume();
    }
};

$exports['pauseImpl'] = function ($stream) {
    if (method_exists($stream, 'pause')) {
        $stream->pause();
    }
};

$exports['isPausedImpl'] = function ($stream) {
    return method_exists($stream, 'isPaused') ? $stream->isPaused() : false;
};

$exports['pipeImpl'] = function ($source, $destination) {
    if (method_exists($source, 'pipe')) {
        return $source->pipe($destination);
    }
    return $destination;
};

$exports['pipeCbImpl'] = function ($source, $destination, $options) {
    if (method_exists($source, 'pipe')) {
        $source->pipe($destination);
    }
};

$exports['unpipeAllImpl'] = function ($stream) {
    if (method_exists($stream, 'unpipe')) {
        $stream->unpipe();
    }
};

$exports['unpipeImpl'] = function ($source, $destination) {
    if (method_exists($source, 'unpipe')) {
        $source->unpipe($destination);
    }
};

$exports['readImpl'] = function ($stream) {
    return method_exists($stream, 'read') ? $stream->read() : null;
};

$exports['readSizeImpl'] = function ($stream, $size) {
    return method_exists($stream, 'read') ? $stream->read($size) : null;
};

$exports['writeImpl'] = function ($stream, $buffer) {
    if ($stream instanceof MockStream) {
        return true;
    }
    if (method_exists($stream, 'write')) {
        $stream->write($buffer);
    } elseif (isset($stream->write)) {
        $method = $stream->write;
        $method($buffer);
    }
    return true;
};

$writeWithCallback = function ($stream, $buffer, $callback) {
    if ($stream instanceof MockStream) {
        if ($stream->streamErr !== null) {
            $callback($stream->streamErr);
            return;
        }
        if ($stream->streamClosed) {
            $callback(new \Exception('write after end'));
            return;
        }
        $callback(null);
        return;
    }
    if (method_exists($stream, 'write')) {
        $stream->write($buffer);
    } elseif (isset($stream->write)) {
        $method = $stream->write;
        $method($buffer);
    }
    $callback(null);
};

$exports['writeCbImpl'] = $writeWithCallback;

$exports['writeStringCbImpl'] = function ($stream, $string, $encoding, $callback) use (
    $writeWithCallback,
) {
    $writeWithCallback($stream, $string, $callback);
};

$exports['corkImpl'] = function ($stream) {
    if (method_exists($stream, 'cork')) {
        $stream->cork();
    }
};

$exports['uncorkImpl'] = function ($stream) {
    if (method_exists($stream, 'uncork')) {
        $stream->uncork();
    }
};

$exports['setDefaultEncodingImpl'] = function ($stream, $encoding) {
    if (method_exists($stream, 'setDefaultEncoding')) {
        $stream->setDefaultEncoding($encoding);
    }
};

$exports['writeableImpl'] = function ($stream) {
    return true;
};

$exports['writeableEndedImpl'] = function ($stream) {
    if ($stream instanceof MockStream) {
        return $stream->streamClosed;
    }
    return false;
};

$exports['writeableCorkedImpl'] = function ($stream) {
    return false;
};

$exports['erroredImpl'] = function ($stream) {
    if ($stream instanceof MockStream && $stream->streamErr !== null) {
        return $stream->streamErr;
    }
    return null;
};

$exports['writeableFinishedImpl'] = function ($stream) {
    if ($stream instanceof MockStream) {
        return $stream->streamClosed;
    }
    return false;
};

$exports['writeableHighWaterMarkImpl'] = function ($stream) {
    return 0;
};

$exports['writeableLengthImpl'] = function ($stream) {
    return 0;
};

$exports['writeableNeedDrainImpl'] = function ($stream) {
    return false;
};

$exports['destroyImpl'] = function ($stream) {
    if ($stream instanceof MockStream) {
        $stream->streamDestroyed = true;
        return;
    }
    if (method_exists($stream, 'destroy')) {
        $stream->destroy();
    } elseif (isset($stream->destroy)) {
        $method = $stream->destroy;
        $method();
    }
};

$exports['destroyErrorImpl'] = function ($stream, $error) {
    if ($stream instanceof MockStream) {
        $stream->streamDestroyed = true;
        $stream->streamErr = $error;
        return;
    }
    if (method_exists($stream, 'destroy')) {
        $stream->destroy($error);
    } elseif (isset($stream->destroy)) {
        $method = $stream->destroy;
        $method($error);
    }
};

$exports['closedImpl'] = function ($stream) {
    if ($stream instanceof MockStream) {
        return $stream->streamClosed;
    }
    return false;
};

$exports['destroyedImpl'] = function ($stream) {
    if ($stream instanceof MockStream) {
        return $stream->streamDestroyed;
    }
    return false;
};

$exports['allowHalfOpenImpl'] = function ($stream) {
    return false;
};

$exports['pipelineImpl'] = function ($source, $transforms, $destination, $callback) {
    $callback(null);
};

$exports['readableFromStrImpl'] = function ($string, $encoding) {
    return new MockStream();
};

$exports['readableFromBufImpl'] = function ($buffer) {
    return new MockStream();
};

$exports['newPassThrough'] = function () {
    return new MockStream();
};

return $exports;
