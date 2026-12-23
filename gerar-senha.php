<?php
    $senha = "123";
    $hash = password_hash($senha, PASSWORD_BCRYPT);
    echo $hash;