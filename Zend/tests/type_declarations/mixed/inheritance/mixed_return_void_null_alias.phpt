--TEST--
Test that a mixed return type can be overridden by the void type, alias of null
--FILE--
<?php

class Foo
{
    public function method(): mixed {}
}

class Bar extends Foo
{
    public function method(): void {}
}

?>
OK
--EXPECT--
OK
