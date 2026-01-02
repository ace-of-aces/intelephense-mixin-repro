<?php

namespace App;

use App\Mixins\MyMixin;

/**
 * @mixin Mixins\MyMixin
 */
class MixinConsumer
{
    public function sayHello(): string
    {
        return 'Hello from MixinConsumer!';
    }

    public function __call($name, $arguments)
    {
        $mixin = new MyMixin;
        if (method_exists($mixin, $name)) {
            return call_user_func_array([$mixin, $name], $arguments);
        }
        throw new \BadMethodCallException("Method {$name} does not exist.");
    }
}
