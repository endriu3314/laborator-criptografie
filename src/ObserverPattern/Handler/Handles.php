<?php

namespace AndreiCroitoruRusan\ObserverPattern\Handler;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS|Attribute::IS_REPEATABLE)]
class Handles
{
    public function __construct(public string $event) {}
}