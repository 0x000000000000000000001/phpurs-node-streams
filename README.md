# phpurs-node-streams

> PHPurs library: see the [PHP library development guide](https://github.com/0x000000000000000000001/phpurs/blob/main/docs/libraries.md) for FFI conventions and test commands. Run tests with `spago fetch && phpurs --spago-test --main Test.Main --output output --bundle && php output/Test.Main/main.mod.php`.

[![Latest release](http://img.shields.io/github/release/purescript-node/purescript-node-streams.svg)](https://github.com/purescript-node/purescript-node-streams/releases)
[![Build status](https://github.com/purescript-node/purescript-node-streams/workflows/CI/badge.svg?branch=master)](https://github.com/purescript-node/purescript-node-streams/actions?query=workflow%3ACI+branch%3Amaster)
[![Pursuit](https://pursuit.purescript.org/packages/purescript-node-streams/badge)](https://pursuit.purescript.org/packages/purescript-node-streams)

A wrapper for Node's [Stream API](https://nodejs.org/api/stream.html).

See the `example` directory for a usage example.

## PHP runtime

`src/Node/Stream.php` adapts existing objects through their stream methods or
callable properties. `readableFromStr`, `readableFromBuf`, and `newPassThrough`
currently create event-only placeholders: they track close/error state but do not
buffer or deliver chunks. `pipeline` only invokes its completion callback, and
several flow-control properties return fixed values. These limitations are
separate from the upstream Node API documented below.

## Installation

```
spago install node-streams
```

## Documentation

Module documentation is [published on Pursuit](http://pursuit.purescript.org/packages/purescript-node-streams).
