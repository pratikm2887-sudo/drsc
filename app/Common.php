<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

function echoAll(array|string|null $data){
    echo "<pre>";

    if(empty($data))
        $data = ['Empty value provided.'];
    if(is_array($data))
        print_r($data);
    else 
        echo $data;

    echo "</pre>";
    exit;
}
