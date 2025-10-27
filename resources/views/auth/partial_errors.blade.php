<?php
/**
 * Created by PhpStorm.
 * User: Ryan
 * Date: 9/13/2015
 * Time: 2:11 AM
 */
?>
<div class="alert alert-danger display-hide" style="display:block;">
    <button class="close" data-close="alert"></button>
    @foreach($errors->all() as $error)
            <span>{{ $error }}</span>
    @endforeach
</div>
