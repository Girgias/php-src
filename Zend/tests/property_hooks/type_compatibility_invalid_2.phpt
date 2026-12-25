--TEST--
Invalid type compatibility for write-only property
--FILE--
<?php

class A {
    public int|float $a { set {} }
}
class B extends A {
    public int $a { set {} }
}

?>
--EXPECTF--
Fatal error: Declaration of B::$a::set(int $value): null must be compatible with A::$a::set(int|float $value): null in %s on line %d
