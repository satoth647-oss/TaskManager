<?php

class Category extends Lookup
{
    protected $table       = 'category';
    protected $idColumn    = 'id_category';
    protected $labelColumn = 'category';
    protected $orderBy     = 'category';
}
