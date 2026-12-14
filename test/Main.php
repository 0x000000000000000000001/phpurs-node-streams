<?php
declare(strict_types=1);

namespace Test\Main;

// The suite only needs a duplex value to chain with pipe; the mock stream of
// Node.Stream is enough (same model as the reference Go backend).
function newPassThroughStream(): object
{
    if (\function_exists('\Node\Stream\Ffi\newPassThrough')) {
        return \Node\Stream\Ffi\newPassThrough();
    }
    if (\function_exists('\Node\Stream\newPassThrough')) {
        return \Node\Stream\newPassThrough();
    }
    throw new \RuntimeException('Node.Stream.newPassThrough is not available.');
}

function createGzip(): object
{
    return newPassThroughStream();
}

function createGunzip(): object
{
    return newPassThroughStream();
}
