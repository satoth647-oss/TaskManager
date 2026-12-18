<?php

class Status extends Lookup
{
    protected $table       = 'status';
    protected $idColumn    = 'id_status';
    protected $labelColumn = 'status';
    protected $orderBy     = 'id_status';
}
