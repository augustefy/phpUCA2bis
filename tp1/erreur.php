<?php

foreach ($TMessage as &$message) {
    echo $message;
}

try{
    foreach ($TMessage as &$message) {
        echo $message;
    }
} catch (\Cassandra\Exception\DivideByZeroException $e) {

    echo $e->getMessage();
}