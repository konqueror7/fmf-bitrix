<?php

function getUserSessionHash()
{
    $sessionHash = $_SESSION['fixed_session_id'] . $_SESSION['SESS_AUTH']['LOGIN'] . $_SESSION['SESS_AUTH']['EMAIL'];
    return md5($sessionHash);
}