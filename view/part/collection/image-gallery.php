<?php
module("collection\Gallery");
$gallery = new MiMFa\Module\Collection\Gallery(get($data, "Items"));
$gallery->Render();