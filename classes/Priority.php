<?php

class Priority extends Lookup
{
    protected $table       = 'priority';
    protected $idColumn    = 'id_priority';
    protected $labelColumn = 'label';
    protected $orderBy     = 'priority';
}
